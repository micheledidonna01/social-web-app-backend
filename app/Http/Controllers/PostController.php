<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){
        $posts = Post::all();
        return response()->json($posts, 200);
    }

    public function show($id){
        $post = Post::find($id);

        if(!$post){
            return response()->json(['message' => 'Post not found'], 404);
        }
        return response()->json($post, 200);
    }

    public function store(Request $request)
    {
        // Non devi richiedere user_id nella validazione se lo prendi dall'utente autenticato
        $dataPost = $request->validate([
            'description' => 'required|string',
            // Rimuovi 'user_id' => 'required|exists:users,id',
        ]);

        $post = Post::create([
            'description' => $dataPost['description'],
            'user_id' => auth()->id(), // ✅ Ottieni l'ID dall'utente autenticato
        ]);

        return response()->json($post, 201);
    }

    public function update(Request $request, $id){
        $dataPost = $request->validate([
            'description' => 'required|string',
            'user_id' => 'required|exists:users,id',
        ]);

        $post = Post::find($id);

        if(!$post){
            return response()->json(['message' => 'Post not found'], 404);
        }

        $post->update([
            'description' => $dataPost['description'],
            'user_id' => $dataPost['user_id'],
        ]);

        return response()->json($post, 200);
    }

    public function destroy($id){
        $post = Post::find($id);

        if(!$post){
            return response()->json(['message' => 'Post not found'], 404);
        }

        $post->delete();
        return response()->json(['message' => 'Post deleted'], 204);
    }

    public function images($postId){
        $post = Post::with('images')->find($postId);

        if(!$post){
            return response()->json(['error' => 'Post not found'], 404);

        }
        
        return response()->json($post->images, 200);
    }


}
