<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        return News::latest()->get();
    }

    public function show($id)
    {
        $news = News::findOrFail($id);

        $news->image_url = $news->image_path ? asset('storage/' . $news->image_path) : null;

        return response()->json($news);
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
            $imagePath = $request->file('image')->store('news', 'public');
        }

        $news = News::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'author_id' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Noticia creada',
            'news' => $news
        ], 201);
    }



    public function destroy($id)
    {
        $news = News::findOrFail($id);

        $user = auth()->user();
        $isAuthorized = $user && (strtolower($user->role ?? '') === 'admin' || strtolower($user->role ?? '') === 'editor');

        abort_unless($isAuthorized, 403, 'No autorizado');

        if ($news->image_path) {
            $relative = str_replace('/storage/', '', $news->image_path);
            Storage::disk('public')->delete($relative);
        }

        $news->delete();

        return response()->json(['message' => 'Borrado'], 200);
    }
}
