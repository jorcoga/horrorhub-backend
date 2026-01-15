<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminUsersController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'No tienes permisos para ver los usuarios'], 403);
        }

        $users = User::all();
        return response()->json($users);
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,editor,user',
        ]);

        if (Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'No tienes permisos para cambiar el rol'], 403);
        }

        $user->role = $request->role;
        $user->save();

        return response()->json($user);
    }
}
