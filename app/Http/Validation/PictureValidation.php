<?php

namespace App\Http\Validation;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

    class PictureValidation
    {
        public function rules()
        {
            return [
                'title' => 'required|string|max:255',
                'description' => 'required|string|min:8',
                'image' => 'required|image'
            ];
        }

        public function messages()
        {
            return [
                'title.required' => 'Inserer une titre',
                'description.required' => 'La description sont obligatoire',
                'image.required' => 'Vous devez specifier une image',
                'image.image' => 'Votre format d image invalide',
            ];
        }
    }
