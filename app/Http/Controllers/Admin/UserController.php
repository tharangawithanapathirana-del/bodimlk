<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function toggle(User $user)
    {
        
        abort_if($user->id === auth()->id(), 403, 'You cannot suspend yourself.');

        $user->update([
            'status' => $user->status === 'active' ? 'suspended' : 'active',
        ]);

        return back()->with('success', "User {$user->name} is now {$user->status}.");
    }
}