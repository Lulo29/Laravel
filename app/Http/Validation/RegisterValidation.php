<?php

namespace App\Http\Validation;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterValidation
{
    public function rules(){
        return [
            'firstName' => ['required' ,'string','max:255'],
            'lastName' => ['required','string','max:255'],
            'email' => ['required','string','email','max:255','unique:users'],
            'password' => ['required','string','min:8'],
            'confirm_password' => ['required','same:password'],
        ];
      }

      public function messages(){
        return [
            'firstName.required' => 'Le prénom est requis',
            'lastName.required' => 'Le nom est requis',
            'email.required' => 'L\'email est requis',
            'email.unique' => 'Cet email est déjà utilisé',
            'password.required' => 'Le mot de passe est requis',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'confirm_password.required' => 'La confirmation du mot de passe est requise',
            'confirm_password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
        ];
      }

}
