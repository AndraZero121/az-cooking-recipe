<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function toggle(Request $request, Recipe $recipe): RedirectResponse
    {
        $user = $request->user();

        $existing = $recipe->bookmarks()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $message = 'Resep dihapus dari bookmark.';
        } else {
            $recipe->bookmarks()->create(['user_id' => $user->id]);
            $message = 'Resep berhasil dibookmark.';
        }

        return back()->with('status', $message);
    }
}
