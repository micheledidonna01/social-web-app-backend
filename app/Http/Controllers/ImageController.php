<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;


class ImageController extends Controller
{
    public function serveImage($filename)
    {
        $path = 'profile_images/' . $filename;

        if (!Storage::disk('public')->exists($path)) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        $file = Storage::disk('public')->get($path);
        $type = Storage::disk('public')->mimeType($path);

        return response($file, 200)->header('Content-Type', $type);
    }
    public function viewImage(){
        $images = Image::all();

        return response()->json($images, 200);
    }

    public function viewAimage($id){
        $image = Image::find($id);

        if(!$image){
            return response()->json(['message' => 'Image not found'], 404);
        }

        return response()->json($image, 200);
    }

    public function viewImagePost($id){
        $images = Image::where('post_id', $id)->get();

        if(!$images){
            return response()->json(['message' => 'Images not found'], 404);
        }

        return response()->json($images, 200);
    }

    public function addImage(Request $request){
        $dataImage = $request->validate([
            'image_path' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'post_id' => 'required|exists:posts,id',
        ]);

        
        $image = Image::create([
            'post_id' => $request->post_id,
            'image_path' => $dataImage['image_path'],
        ]);

        if($image->image_path){
            Storage::delete('public/' . $image->image_path);
        }

        $path = $request->file('image_path')->store('image_path', 'public');
        $image->image_path = $path;
        $image->save();
        
        return response()->json($image, 201);
    }


}
