<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RecipeLikeController extends Controller
{
    public function toggle(Request $request, Recipe $recipe): RedirectResponse
    {
        $user = $request->user();

        $existing = $recipe->likes()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $message = 'Like dihapus.';
        } else {
            $recipe->likes()->create(['user_id' => $user->id]);
            $message = 'Resep disukai.';
        }

        return back()->with('status', $message);
    }
}
