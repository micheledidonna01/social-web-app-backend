<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    

    //funzione per registrarsi
    public function register(Request $request){
        $validateData = $request->validate([
            'name' => 'required|min:3|max:255|string',
            // 'sesso' => 'required|in:maschio,femmina', 
            // 'data_nascita' => 'required|date',
            'email' => 'required|email|unique:users,email|string',
            'password' => [
                'required',
                'min:6',
                'max:255',
                'string',
                // 'regex:/^(?=.*[A-Z])(?=.*[^a-zA-Z\d]).+$/', // Almeno una maiuscola e un carattere speciale
            ],
        ]);


        //creo l'utente
        $user = User::create([
            'name' => $validateData['name'],
            // 'sesso' => $validateData['sesso'],
            // 'data_nascita' => $validateData['data_nascita'],
            'email' => $validateData['email'],
            'password' => Hash::make($validateData['password']),
        ]);

        Auth::login($user);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Registrazione avvenuta con successo',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 201);

        // return redirect()->route('/homepage')->with('success', 'La registrazione è avvenuta con successo');
    }

    //funzione per loggare
    // public function login(Request $request){
    //     $validateData = $request->validate([
    //         'email' => 'required|email|string',
    //         'password' => 'required|min:6|max:255|string',
    //     ]);

    //     if(Auth::attempt($validateData)){
    //         $request->session()->regenerate();
    //         return redirect()->route('/homepage')->with('success', 'Login effettuato con successo');
    //     }


    //     return back()->withErrors([
    //         'email' => 'Credenziali non corrette',
    //     ])->onlyInput('email');


    // }
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Credenziali non valide'
            ], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 200);
    }



    //funzione logout
    public function logout(Request $request)
    {
        if (Auth::check()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json(['message' => 'Logout effettuato con successo'], 200);
    }


    public function getUserPosts($user_id){
        $posts = Post::where('user_id', $user_id)->get();

        if(!$posts){
            return response()->json(['message' => 'Posts not found'], 404);
        }
        
        return response()->json($posts, 200);
    }

}
