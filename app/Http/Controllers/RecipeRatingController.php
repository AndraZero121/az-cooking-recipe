<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\RecipeRating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RecipeRatingController extends Controller
{
    public function store(Request $request, Recipe $recipe): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        RecipeRating::updateOrCreate(
            [
                'recipe_id' => $recipe->id,
                'user_id' => $request->user()->id,
            ],
            ['rating' => $data['rating']]
        );

        $recipe->refreshRatingAggregate();

        return back()->with('status', 'Terima kasih sudah memberikan rating!');
    }
}
