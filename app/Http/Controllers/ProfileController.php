<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    public function updateProfilePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user = $request->user();

        try {
            if ($request->hasFile('profile_picture')) {
                $path = $request->file('profile_picture')->store('profile_pictures', 'public');

                $user->profile_picture = $path;
                $user->save();

                return response()->json(['message' => 'Foto de perfil actualizada correctamente.', 'profile_picture' => $path]);
            } else {
                return response()->json(['error' => 'No se ha recibido ninguna imagen.'], 400);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar la foto de perfil.', 'details' => $e->getMessage()], 500);
        }
    }
}
