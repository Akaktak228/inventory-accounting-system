<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in([
                'admin',
                'chairman',
                'employee',
            ])],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'is_blocked' => false,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Пользователь создан.');
    }

    public function toggleBlock(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Нельзя заблокировать собственную учётную запись.'
            );
        }

        $user->update([
            'is_blocked' => !$user->is_blocked,
        ]);

        return back()->with('success', 'Статус пользователя изменён.');
    }
}
