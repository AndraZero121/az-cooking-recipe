<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecipeApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString() ?: 'pending';

        $recipes = Recipe::query()
            ->with('author')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.recipes.index', [
            'recipes' => $recipes,
            'status' => $status,
        ]);
    }

    public function approve(Request $request, Recipe $recipe): RedirectResponse
    {
        $recipe->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $request->user()->id,
            'published_at' => $recipe->published_at ?? now(),
        ]);

        return back()->with('status', 'Resep disetujui dan tayang di website.');
    }

    public function reject(Recipe $recipe): RedirectResponse
    {
        $recipe->update([
            'status' => 'rejected',
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return back()->with('status', 'Resep ditandai sebagai ditolak.');
    }
}
