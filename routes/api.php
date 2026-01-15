<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\UserController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\BeastController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminUsersController;

use App\Models\User;
use Illuminate\Support\Facades\Mail;


// =====================
// ADMIN USERS
// =====================

Route::get('admin/users', [AdminUsersController::class, 'index'])->middleware('auth:api');

Route::patch('admin/users/{user}/role', [AdminUsersController::class, 'updateRole'])->middleware('auth:api');

// =====================
// AUTH
// =====================
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [UserController::class, 'logout']);

    Route::get('/me', function (Request $request) {
        return $request->user();
    });

    // Foto perfil
    Route::post('/profile/update-picture', [ProfileController::class, 'updateProfilePicture']);
});


// =====================
// STORIES (Relatos)
// =====================
Route::get('/stories', [StoryController::class, 'index']);
Route::get('/stories/{story}', [StoryController::class, 'show']);

Route::middleware(['auth:sanctum', 'role:admin,editor'])->group(function () {
    Route::post('/stories', [StoryController::class, 'store']);
    Route::put('/stories/{story}', [StoryController::class, 'update']);
    Route::delete('/stories/{story}', [StoryController::class, 'destroy']);
});


// =====================
// NEWS (Noticias)
// =====================
Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{news}', [NewsController::class, 'show']);

Route::middleware(['auth:sanctum', 'role:admin,editor'])->group(function () {
    Route::post('/news', [NewsController::class, 'store']);
    Route::put('/news/{news}', [NewsController::class, 'update']);
    Route::delete('/news/{news}', [NewsController::class, 'destroy']);
});

// Comentarios en noticias
Route::get('/news/{news}/comments', [CommentController::class, 'indexNews']); 
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/news/{news}/comments', [CommentController::class, 'storeNews']);  
});


// =====================
// COMMENTS
// =====================
Route::get('/stories/{story}/comments', [CommentController::class, 'indexStory']);
Route::get('/news/{news}/comments', [CommentController::class, 'indexNews']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/stories/{story}/comments', [CommentController::class, 'storeStory']);
    Route::post('/news/{news}/comments', [CommentController::class, 'storeNews']);

    // Borrar comentario: lo controla el controlador (dueño o admin/editor)
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
});


// =====================
// BESTIARY (Monstruos)
// =====================
Route::get('/bestiary', [BeastController::class, 'index']);
Route::get('/bestiary/{beast}', [BeastController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/bestiary/{beast}/vote', [BeastController::class, 'vote']);
});

Route::middleware(['auth:sanctum', 'role:admin,editor'])->group(function () {
    Route::post('/bestiary', [BeastController::class, 'store']);
    Route::put('/bestiary/{beast}', [BeastController::class, 'update']);
    Route::delete('/bestiary/{beast}', [BeastController::class, 'destroy']);
});


// =====================
// ADMIN
// =====================
Route::middleware(['auth:sanctum', 'role:admin'])->get('/admin/users', function () {
    return response()->json(User::all());
});
