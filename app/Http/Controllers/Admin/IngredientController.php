<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IngredientController extends Controller
{
    public function index(): View
    {
        $ingredients = Ingredient::orderBy('name')->paginate(20);

        return view('admin.ingredients.index', [
            'ingredients' => $ingredients,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:ingredients,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'default_unit' => ['required', 'string', 'max:50'],
            'unit_hints' => ['nullable', 'string', 'max:200'],
            'is_available' => ['boolean'],
        ]);

        Ingredient::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'default_unit' => $data['default_unit'],
            'unit_hints' => $this->normalizeUnits($data['unit_hints'] ?? ''),
            'is_available' => $request->boolean('is_available', true),
        ]);

        return back()->with('status', 'Bahan makanan baru berhasil ditambahkan.');
    }

    public function update(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('ingredients', 'name')->ignore($ingredient->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'default_unit' => ['required', 'string', 'max:50'],
            'unit_hints' => ['nullable', 'string', 'max:200'],
            'is_available' => ['boolean'],
        ]);

        $ingredient->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'default_unit' => $data['default_unit'],
            'unit_hints' => $this->normalizeUnits($data['unit_hints'] ?? ''),
            'is_available' => $request->boolean('is_available'),
        ]);

        return back()->with('status', 'Data bahan berhasil diperbarui.');
    }

    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        if ($ingredient->recipeIngredients()->exists()) {
            return back()->withErrors('Bahan sedang dipakai oleh resep dan tidak dapat dihapus.');
        }

        $ingredient->delete();

        return back()->with('status', 'Bahan berhasil dihapus.');
    }

    protected function normalizeUnits(?string $units): array
    {
        return collect(explode(',', (string) $units))
            ->map(fn ($unit) => trim($unit))
            ->filter()
            ->values()
            ->all();
    }
}
