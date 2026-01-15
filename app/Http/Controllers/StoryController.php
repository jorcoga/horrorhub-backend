<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoryController extends Controller
{
    
    public function index()
    {
        return Story::latest()->get();  
    }

    
    public function show($id)
    {
        $story = Story::findOrFail($id);

        
        $story->image_url = $story->image_path ? asset('storage/' . $story->image_path) : null;

        return response()->json($story);
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',  
            'content' => 'required|string',  
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',  
        ]);

        $imagePath = null;

        
        if ($request->hasFile('image')) {
            
            $imagePath = $request->file('image')->store('stories', 'public');
        }

        
        $story = Story::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image_path' => $imagePath,  
            'author_id' => $request->user()->id,  
        ]);

        
        return response()->json([
            'message' => 'Relato creado con éxito.',
            'story' => $story
        ], 201);
    }

    
    public function destroy($id)
    {
        $story = Story::findOrFail($id);

        
        $user = auth()->user();
        $isAuthorized = $user && (strtolower($user->role ?? '') === 'admin' || strtolower($user->role ?? '') === 'editor');

        
        abort_unless($isAuthorized, 403, 'No autorizado');

        
        if ($story->image_path) {
            
            $relative = str_replace('/storage/', '', $story->image_path);
            Storage::disk('public')->delete($relative);
        }

        
        $story->delete();

        return response()->json(['message' => 'Relato borrado con éxito.'], 200);
    }
}
