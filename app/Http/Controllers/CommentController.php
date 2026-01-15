<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\News;
use App\Models\Comment;
use Illuminate\Http\Request;

use App\Notifications\StoryCommentNotification;
use App\Notifications\NewsCommentNotification;
use Illuminate\Support\Facades\Log;

class CommentController extends Controller
{
    // =========================
    // STORY COMMENTS
    // =========================
    public function storeStory(Story $story, Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $user = $request->user();
        $comment = $story->comments()->create([
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

        $owner = $story->author; // :contentReference[oaicite:2]{index=2}

        Log::info("MAIL_NOTIFY_STORY", [
            'story_id' => $story->id,
            'owner_id' => optional($owner)->id,
            'owner_email' => optional($owner)->email,
            'commenter_id' => $user->id,
            'same_user' => $owner && $owner->id === $user->id,
        ]);


        // No notificar al mismo usuario
        if ($owner && $owner->id !== $user->id) {
            $excerpt = mb_strimwidth(strip_tags((string) $comment->content), 0, 120, "…");

            $owner->notify(new StoryCommentNotification([
                'story_id' => $story->id,
                'story_title' => $story->title ?? 'Hilo',
                'comment_id' => $comment->id,
                'by_username' => $user->username,
                'excerpt' => $excerpt,
            ]));
        }

        return response()->json(['message' => 'Comentario creado', 'comment' => $comment], 201);
    }

    public function indexStory(Story $story)
    {
        return $story->comments()
            ->with('user:id,username')
            ->latest()
            ->get();
    }

    // =========================
    // NEWS COMMENTS
    // =========================
    public function storeNews(News $news, Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $user = $request->user();

        $comment = $news->comments()->create([
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

       
        $owner = $news->author; 

        if ($owner && $owner->id !== $user->id) {
            $excerpt = mb_strimwidth(strip_tags((string) $comment->content), 0, 120, "…");

            $owner->notify(new NewsCommentNotification([
                'news_id' => $news->id,
                'news_title' => $news->title ?? 'Noticia',
                'comment_id' => $comment->id,
                'by_username' => $user->username,
                'excerpt' => $excerpt,
            ]));
        }

        return response()->json(['message' => 'Comentario creado', 'comment' => $comment], 201);
    }

    public function indexNews(News $news)
    {
        return $news->comments()
            ->with('user:id,username')
            ->latest()
            ->get();
    }

    // =========================
    // DELETE COMMENT
    // =========================
    public function destroy(Comment $comment, Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin' || $user->role === 'editor' || $comment->user_id === $user->id) {
            $comment->delete();
            return response()->json(['message' => 'Comentario eliminado']);
        }

        return response()->json(['message' => 'No tienes permisos'], 403);
    }
}
