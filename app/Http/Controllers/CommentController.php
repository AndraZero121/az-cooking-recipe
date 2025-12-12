<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Recipe $recipe): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'body' => ['required', 'string', 'max:1000'],
        ];

        if (!$user) {
            $rules['author_name'] = ['required', 'string', 'max:120'];
            $rules['author_email'] = ['required', 'email'];
        } else {
            $rules['author_name'] = ['nullable', 'string', 'max:120'];
            $rules['author_email'] = ['nullable', 'email'];
        }

        $data = $request->validate($rules);

        $recipe->comments()->create([
            'user_id' => $user?->id,
            'author_name' => $user?->name ?? ($data['author_name'] ?? null),
            'author_email' => $user?->email ?? ($data['author_email'] ?? null),
            'body' => $data['body'],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('recipes.show', $recipe)->with('status', 'Komentar berhasil dikirim.');
    }

    public function destroy(Request $request, Recipe $recipe, Comment $comment): RedirectResponse
    {
        $user = $request->user();

        if ($comment->recipe_id !== $recipe->id) {
            abort(404);
        }

        if (!$user || ($user->id !== $recipe->user_id && !$user->isAdmin())) {
            abort(403, 'Anda tidak boleh menghapus komentar ini.');
        }

        $comment->delete();

        return back()->with('status', 'Komentar berhasil dihapus.');
    }
}
