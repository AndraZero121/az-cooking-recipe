<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Services\RecipeSearchService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        private readonly RecipeSearchService $recipeSearch
    ) {
    }

    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->toString();
        $ingredientIds = collect($request->input('ingredient_ids', []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->all();

        $available = collect($request->input('available_ingredients', []))
            ->map(fn ($item) => [
                'ingredient_id' => (int) ($item['ingredient_id'] ?? 0),
                'quantity' => (float) ($item['quantity'] ?? 0),
            ])
            ->filter(fn ($item) => $item['ingredient_id'] > 0)
            ->values()
            ->all();

        $recipesQuery = Recipe::query()
            ->with(['author', 'ingredients'])
            ->approved()
            ->latest('approved_at');

        if ($search) {
            $recipesQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        if (!empty($ingredientIds)) {
            $recipesQuery->whereHas('ingredients', fn ($query) => $query->whereIn('ingredients.id', $ingredientIds));
        }

        $recipes = $recipesQuery->paginate(9)->withQueryString();
        $ingredients = Ingredient::orderBy('name')->get();
        $makeableRecipes = !empty($available)
            ? $this->recipeSearch->recipesThatCanBeMade($available)
            : collect();

        return view('home', [
            'recipes' => $recipes,
            'ingredients' => $ingredients,
            'search' => $search,
            'selectedIngredients' => $ingredientIds,
            'availableIngredients' => $available,
            'makeableRecipes' => $makeableRecipes,
        ]);
    }
}
