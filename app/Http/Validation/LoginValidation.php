<?php

namespace App\Http\Validation;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class LoginValidation
{
    public function rules()
    {
        return [
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'L\'email est requis',
            'email.email' => 'Veuillez entrer une adresse email valide',
            'email.max' => 'L\'email ne doit pas dépasser 255 caractères',
            'password.required' => 'Le mot de passe est requis',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'password.string' => 'Le mot de passe doit être une chaîne de caractères',
        ];
    }
}
