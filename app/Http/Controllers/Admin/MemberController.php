<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $members = User::members()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.members.index', [
            'members' => $members,
            'filterStatus' => $status,
        ]);
    }

    public function suspend(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->withErrors('Tidak dapat suspend admin.');
        }

        $user->update([
            'status' => 'suspended',
            'suspended_at' => now(),
        ]);

        return back()->with('status', "Member {$user->name} disuspend.");
    }

    public function activate(User $user): RedirectResponse
    {
        $user->update([
            'status' => 'active',
            'suspended_at' => null,
        ]);

        return back()->with('status', "Member {$user->name} diaktifkan kembali.");
    }
}
