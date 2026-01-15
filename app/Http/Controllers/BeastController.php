<?php

namespace App\Http\Controllers;

use App\Models\Monster;
use App\Models\MonsterVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeastController extends Controller
{
    public function index()
    {
        $monsters = Monster::withCount('votes')
            ->orderByDesc('votes_count')
            ->orderByDesc('danger_level')
            ->get();

        return response()->json($monsters);
    }

    public function show(Monster $beast)
    {

        $monster = Monster::withCount('votes')->findOrFail($beast->id);
        return response()->json($monster);
    }

    public function vote(Request $request, Monster $beast)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        MonsterVote::updateOrCreate(
            ['monster_id' => $beast->id, 'user_id' => $user->id],
            ['value' => 1]
        );

        return response()->json(['message' => 'Voto registrado']);
    }

   public function store(Request $request)
{
    $user = $request->user();
    if (!$user) {
        return response()->json(['message' => 'No autenticado'], 401);
    }

    $data = $request->validate([
        'name' => 'required|string|max:120',
        'short_desc' => 'required|string|max:255',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096', // Validación de imagen
    ]);

    try {
        $imagePath = null;
        $imageUrl = null;

        if ($request->hasFile('image')) {
            // Almacenar la imagen en el disco 'public'
            $imagePath = $request->file('image')->store('bestiary', 'public');
            
            // Generar la URL accesible públicamente
            $imageUrl = '/storage/' . $imagePath;  // Esto es lo que el navegador usará para mostrar la imagen
        }

        // Crear el monstruo con los datos recibidos
        $monster = Monster::create([
            'name' => $data['name'],
            'short_desc' => $data['short_desc'],
            'description' => $data['description'],
            'image_path' => $imagePath,  // Ruta completa del archivo en el servidor
            'image_url' => $imageUrl,    // URL pública accesible para el frontend
        ]);

        return response()->json($monster, 201);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Error al crear la criatura.',
            'details' => $e->getMessage(),
        ], 500);
    }
}



    public function update(Request $request, Monster $beast)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:120',
            'origin' => 'nullable|string|max:120',
            'type' => 'nullable|string|max:80',
            'danger_level' => 'nullable|integer|min:1|max:5',
            'short_desc' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'weaknesses' => 'nullable|string',
            'habitat' => 'nullable|string|max:120',
            'first_recorded' => 'nullable|string|max:60',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
        ]);

        try {
    
            if ($request->hasFile('image')) {
                if (!empty($beast->image_url)) {
                    $relative = str_replace('/storage/', '', $beast->image_url);
                    Storage::disk('public')->delete($relative);
                }

                $path = $request->file('image')->store('bestiary', 'public');
                $beast->image_url = '/storage/' . $path;
            }

    
            foreach ([
                'name','origin','type','danger_level','short_desc','description',
                'weaknesses','habitat','first_recorded'
            ] as $field) {
                if (array_key_exists($field, $data)) {
                    $beast->{$field} = $data[$field];
                }
            }

            $beast->save();

    
            $fresh = Monster::withCount('votes')->findOrFail($beast->id);
            return response()->json($fresh);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar la criatura.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request, Monster $beast)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        try {
            if (!empty($beast->image_url)) {
                $relative = str_replace('/storage/', '', $beast->image_url);
                Storage::disk('public')->delete($relative);
            }

            $beast->delete();
            return response()->json(['message' => 'Criatura borrada']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al borrar la criatura.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }
}
