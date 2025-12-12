<?php

namespace App\Services;

use App\Models\Recipe;
use Illuminate\Support\Collection;

class RecipeSearchService
{
    /**
     * @param array<int, array{ingredient_id:int, quantity:float}> $availableIngredients
     */
    public function recipesThatCanBeMade(array $availableIngredients): Collection
    {
        $availableMap = collect($availableIngredients)
            ->groupBy('ingredient_id')
            ->map(fn ($items) => $items->sum('quantity'));

        if ($availableMap->isEmpty()) {
            return collect();
        }

        $recipes = Recipe::approved()
            ->with('recipeIngredients')
            ->get();

        return $recipes->filter(function (Recipe $recipe) use ($availableMap) {
            foreach ($recipe->recipeIngredients as $recipeIngredient) {
                $providedQuantity = (float) $availableMap->get($recipeIngredient->ingredient_id, 0);

                if ($providedQuantity < $recipeIngredient->quantity) {
                    return false;
                }
            }

            return true;
        });
    }
}
