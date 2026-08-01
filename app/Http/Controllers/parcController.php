<?php

namespace App\Http\Controllers;

use App\Models\Parc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Validation\ParcValidation;
use Illuminate\Support\Facades\Validator;

class parcController extends Controller
{
    public function index()
    {
        $parcs = Parc::with('user')->get(); // on récupère les parcs avec l'utilisateur associé
        return response()->json($parcs);
    }

    public function stock(Request $request, ParcValidation $validation)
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

        $picture = Parc::create([
            'image' => $fileNameToStore,
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'user_id' => Auth::user()->id,
        ]);
        return response()->json($picture);
    }
}
