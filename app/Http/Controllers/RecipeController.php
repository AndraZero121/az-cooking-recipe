<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function create(): View
    {
        $ingredients = Ingredient::orderBy('name')->get();

        return view('recipes.create', [
            'ingredients' => $ingredients,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'instructions' => ['required', 'string'],
            'steps_text' => ['nullable', 'string'],
            'steps' => ['array'],
            'serving_size' => ['nullable', 'integer', 'min:1', 'max:20'],
            'prep_minutes' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'cook_minutes' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.ingredient_id' => ['required', 'exists:ingredients,id'],
            'ingredients.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'ingredients.*.unit' => ['required', 'string', 'max:50'],
            'ingredients.*.preparation' => ['nullable', 'string', 'max:120'],
            'ingredients.*.notes' => ['nullable', 'string', 'max:255'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $steps = $this->normalizeSteps($request);

        $status = $user->isAdmin() ? 'approved' : 'pending';
        $approvedFields = $user->isAdmin() ? ['approved_at' => now(), 'approved_by' => $user->id] : [];

        $coverImagePath = $request->file('cover_image')
            ? $request->file('cover_image')->store('recipes', 'public')
            : null;

        $recipe = DB::transaction(function () use ($user, $data, $steps, $status, $approvedFields, $coverImagePath) {
            $recipe = Recipe::create(array_merge([
                'user_id' => $user->id,
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'instructions' => $data['instructions'],
                'steps' => $steps,
                'serving_size' => $data['serving_size'] ?? 1,
                'prep_minutes' => $data['prep_minutes'] ?? 0,
                'cook_minutes' => $data['cook_minutes'] ?? 0,
                'difficulty' => $data['difficulty'],
                'status' => $status,
                'cover_image_path' => $coverImagePath,
                'average_rating' => 0,
                'ratings_count' => 0,
            ], $approvedFields));

            $this->syncRecipeIngredients($recipe, $data['ingredients']);

            return $recipe;
        });

        $message = $user->isAdmin()
            ? 'Resep berhasil dibuat dan langsung tayang.'
            : 'Resep berhasil dibuat dan menunggu approval admin.';

        return redirect()->route('recipes.show', $recipe)->with('status', $message);
    }

    public function show(Recipe $recipe)
    {
        $recipe->load([
            'author',
            'ingredients',
            'recipeIngredients.ingredient',
            'comments' => fn ($query) => $query->latest(),
            'ratings',
        ])->loadCount(['likes', 'bookmarks']);

        $user = Auth::user();

        if ($recipe->status !== 'approved' && (!$user || ($user->id !== $recipe->user_id && !$user->isAdmin()))) {
            abort(404);
        }

        $hasLiked = $user ? $recipe->likes()->where('user_id', $user->id)->exists() : false;
        $hasBookmarked = $user ? $recipe->bookmarks()->where('user_id', $user->id)->exists() : false;
        $userRating = $user ? $recipe->ratings()->where('user_id', $user->id)->value('rating') : null;

        return view('recipes.show', [
            'recipe' => $recipe,
            'hasLiked' => $hasLiked,
            'hasBookmarked' => $hasBookmarked,
            'userRating' => $userRating,
        ]);
    }

    public function mine(Request $request): View
    {
        $recipes = $request->user()
            ->recipes()
            ->withCount(['likes', 'bookmarks', 'comments'])
            ->latest()
            ->paginate(10);

        return view('recipes.mine', ['recipes' => $recipes]);
    }

    public function liked(Request $request): View
    {
        $recipes = Recipe::with('author')
            ->withCount(['likes', 'bookmarks'])
            ->whereHas('likes', fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(10);

        return view('recipes.liked', ['recipes' => $recipes]);
    }

    public function bookmarked(Request $request): View
    {
        $recipes = Recipe::with('author')
            ->withCount(['likes', 'bookmarks'])
            ->whereHas('bookmarks', fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(10);

        return view('recipes.bookmarked', ['recipes' => $recipes]);
    }

    protected function normalizeSteps(Request $request): array
    {
        $steps = collect($request->input('steps', []))
            ->map(fn ($step) => trim((string) $step))
            ->filter()
            ->values()
            ->all();

        if (empty($steps) && $request->filled('steps_text')) {
            $steps = collect(preg_split('/\r\n|\r|\n/', $request->string('steps_text')->toString()))
                ->map(fn ($step) => trim($step))
                ->filter()
                ->values()
                ->all();
        }

        return $steps;
    }

    protected function syncRecipeIngredients(Recipe $recipe, array $ingredients): void
    {
        $recipe->recipeIngredients()->delete();

        $payload = collect($ingredients)->map(fn ($item) => [
            'recipe_id' => $recipe->id,
            'ingredient_id' => $item['ingredient_id'],
            'quantity' => $item['quantity'],
            'unit' => $item['unit'],
            'preparation' => $item['preparation'] ?? null,
            'notes' => $item['notes'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ])->all();

        RecipeIngredient::insert($payload);
    }
}
