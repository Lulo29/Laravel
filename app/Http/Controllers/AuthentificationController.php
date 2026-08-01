<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Validation\RegisterValidation;
use App\Http\Validation\LoginValidation;

class AuthentificationController extends Controller
{
   public function register (Request $request, RegisterValidation $validation){
    $validator = Validator::make($request->all(), $validation->rules(), $validation->messages());
    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 401);
    }

    $photoPath = null;
    if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
        $photoPath = $request->file('photo')->store('users/photos', 'public');
    }

     $user = User::create([
        'firstName' => $request->input('firstName'),
        'lastName' => $request->input('lastName'),
        'email' => $request->input('email'),
        'password' => bcrypt($request->input('password')),
        'role' => $request->input('role'),
        'api_token' => Str::random(60),
        'photo' => $photoPath,
    ]);
    return  response()->json($user);
}
public function getUsers()
{
    return response()->json(User::all());
}
public function getUser($id)
{
    $user = User::find($id);
    if (!$user) {
        return response()->json(['message' => 'Utilisateur non trouvé'], 404);
    }

    return response()->json($user);
}

public function login(Request $request, LoginValidation $validation) {
        $validator = Validator::make($request->all(), $validation->rules(), $validation->messages());

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 401);
        }

        if(Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password')])) {
            $user = User::where('email', $request->input('email'))->firstOrFail();
            return response()->json($user);
        } else {
            return response()->json([
                'errors' =>  'bad_credentials'
            ], 401);
        }
    }
}
