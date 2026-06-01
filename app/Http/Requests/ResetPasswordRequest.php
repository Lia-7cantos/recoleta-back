<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email' => 'required|email',
            'codigo' => 'required|string|size:6|regex:/^[0-9]{6}$/',
            'senha' => 'required|string|min:6|max:255',
        ];
    }
}