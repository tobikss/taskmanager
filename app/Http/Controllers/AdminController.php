<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::withCount('tasks')->get();
        $tasks = Task::with(['user', 'category'])->latest()->get();
        return view('admin.index', compact('users', 'tasks'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.index')->with('success', __('messages.role_updated'));
    }
}