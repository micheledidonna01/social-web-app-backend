<?php

use App\Http\Controllers\FollowController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::put('/user', function (Request $request) {
    $user =  $request->user();
    $user->name = $request->input('name');
    $user->email = $request->input('email');
    $user->avatar = $request->input('avatar');
    $user->biography = $request->input('biography');
    $user->is_dark = $request->input('is_dark');
    
    if($request->filled('password')){
        $user->password = Hash::make($request->input('password'));
    }

    $user->save();

    return response()->json($user, 200);
})->middleware('auth:sanctum');


Route::patch('/user', function (Request $request) {
    $user =  $request->user();

    $request->validate([
        'is_dark' => 'sometimes|boolean',
    ]);

    if ($request->has('name')) $user->name = $request->input('name');
    if ($request->has('email')) $user->email = $request->input('email');

    if ($request->has('avatar')) $user->avatar = $request->input('avatar');

    if ($request->has('biography')) $user->biography = $request->input('biography');

    if ($request->has('is_dark')) {
        $user->is_dark = filter_var($request->input('is_dark'), FILTER_VALIDATE_BOOLEAN);
    }

    if ($request->filled('password')) {
        $user->password = Hash::make($request->input('password'));
    }

    $user->save();

    return response()->json($user, 200);
})->middleware('auth:sanctum');


Route::post('/upload-image', function(Request $request){
    $request->validate([
        'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $user = Auth::user();

    if($user->avatar){
        Storage::delete('public/' . $user->avatar);
    }

    $path = $request->file('avatar')->store('avatar', 'public');
    $user->avatar = $path;
    $user->save();

    return response()->json(['message' => 'Image uploaded successfully'], 200);

})->middleware('auth:sanctum')->name('upload-image');


Route::delete('/delete-image', function(Request $request){
    $user = Auth::user();

    if($user->avatar){
        Storage::delete('public/' . $user->avatar);
        $user->avatar = null;
        $user->save();
        return response()->json(['message' => 'Image deleted successfully'], 200);
    }

})->middleware('auth:sanctum')->name('upload-image');



Route::get('/users/{id}/posts', [UserController::class, 'getUserPosts'])->name('users.posts');

Route::get('/users', function (Request $request) {
    return User::all();
});

Route::get('/users/{id}', function (Request $request, $id) {
    $user =  User::find($id);

    if(!$user){
        return response()->json(['message' => 'User not found'], 404);
    }

    return response()->json($user, 200);

});

// Route::put('/users/{id}', function (Request $request, $id) {
//     $user =  User::findOrFail($id);   


//     $user->name = $request->input('name');
//     $user->email = $request->input('email');
//     $user->password = $request->input('password');
//     $user->save();

//     return response()->json($user, 200);

// })->name('users.update');

//ROTTE PER LA GESTIONE USER
// - Rotta per Registrarsi al social

Route::post('/register', [UserController::class, 'register'])->name('register');

// - Rotta per effettuare il login
Route::post('/login', [UserController::class, 'login'])->name('login');

// - Rotta per effettuare il logout
Route::middleware('auth:sanctum')->post('/logout', [UserController::class, 'logout'])->name('logout');


//rotte per la gestione dei post
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');

Route::post('/posts', [PostController::class, 'store'])->middleware('auth:sanctum')->name('posts.store');

Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');

Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');

Route::get('/posts/{id}/images', [PostController::class, 'images'])->name('posts.images');

//rotte per la gestione delle immagini
Route::get('/images', [ImageController::class, 'viewImage'])->name('images.view');

Route::get('/images/{id}', [ImageController::class, 'viewAimage'])->name('images.viewAimage');

Route::get('/images-post/{id}', [ImageController::class, 'viewImagePost'])->name('images.viewImagePost');
Route::get('/image-file/{filename}', [ImageController::class, 'serveImage'])->name('images.serve');

Route::post('/images', [ImageController::class, 'addImage'])->name('images.addImage');


//Rotte per la gestione dei follow

Route::get('/follows', [FollowController::class, 'index'])->name('follows.index');
Route::post('/follows', [FollowController::class, 'store'])->name('follows.store');
Route::delete('/follows/{id}', [FollowController::class, 'destroy'])->name('follows.destroy');