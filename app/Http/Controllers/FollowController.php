<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function index()
    {
        $follows = Follow::all();
        return response()->json($follows, 200);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'following_id' => 'required|integer|exists:users,id|different:user_id',
        ]);

        // Evita duplicati
        $alreadyExists = Follow::where('user_id', $validatedData['user_id'])
            ->where('following_id', $validatedData['following_id'])
            ->exists();

        if ($alreadyExists) {
            return response()->json(['message' => 'Hai già seguito questo utente'], 409);
        }

        $follow = Follow::create($validatedData);

        return response()->json($follow, 201);
    }

    public function destroy($id)
    {
        $follow = Follow::find($id);

        if (!$follow) {
            return response()->json(['message' => 'Follow non trovato'], 404);
        }

        $follow->delete();

        return response()->json(['message' => 'Follow rimosso'], 200);
    }
}
