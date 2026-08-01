<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Http\Validation\PictureValidation;

class PictureController extends Controller
{
    //
    public function search(Request $request)
    {
        $param = $request->input('search');
        if($param){
            $pictures = Picture::where('title','like','%'.$param.'%')->get();
        }else{
            $pictures = Picture::all();
        }

        return response()->json($pictures);
    }
    public function show($id)
    {
        $picture = Picture::find($id);
        if (!$picture) {
            return response()->json(['error' => 'Picture not found'], 404);
        }
        return response()->json($picture);
    }
    public function store(Request $request, PictureValidation $validation)
    {
        //return response()->json(Auth::user());
        $validator = Validator::make($request->all(), $validation->rules(), $validation->messages());

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 401);
        }


        $fullFileName = $request->file('image')->getClientOriginalName();
        $fileName = pathinfo($fullFileName, PATHINFO_FILENAME);
        $extension = $request->file('image')->getClientOriginalExtension();
        $fileNameToStore = $fileName . '_' . time() . '.' . $extension;

        $request->file('image')->storeAs('images', $fileNameToStore, 'public');

        $picture = Picture::create([
            'image' => $fileNameToStore,
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'user_id' => Auth::user()->id,
        ]);
        return response()->json($picture);
    }
    public function delete($id)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $picture = Picture::find($id);

        if (!$picture) {
            return response()->json(['message' => 'Picture not found'], 404);
        }

        if ($user->id !== $picture->user_id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // Supprimer le fichier image s'il existe
        \Storage::disk('public')->delete('images/' . $picture->image);

        $picture->delete();

        return response()->json(['message' => 'Picture deleted successfully']);
    }


    public function checkLike($id)
    {
        $picture = Picture::find($id);

        if (Auth::check()) {
            $user = Auth::user();
            $like = Like::where('user_id', $user->id)
                        ->where('picture_id', $id)
                        ->first();

            if ($like) {
                return response()->json(['like' => true], 200);
            }
        }

        return response()->json(['like' => false], 200);
    }
    public function handleLike($id)
    {
        $picture = Picture::find($id);

        if (!$picture) {
            return response()->json(['error' => 'Picture not found'], 404);
        }

        if (Auth::check()) {
            $user = Auth::user();
            $like = Like::where('user_id', $user->id)
                        ->where('picture_id', $id)
                        ->first();

            if ($like) {
                $like->delete();
                return response()->json(['message' => 'Like removed'], 200);
            } else {
                Like::create([
                    'user_id' => $user->id,
                    'picture_id' => $id,
                ]);
                return response()->json(['message' => 'Picture liked'], 200);
            }
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }
    public function getLikeCount($id)
        {
            $picture = Picture::find($id);

            if (!$picture) {
                return response()->json(['error' => 'Image non trouvée'], 404);
            }

            $likeCount = $picture->likes()->count(); // Utilise la relation

            return response()->json(['count' => $likeCount], 200);
        }


}
