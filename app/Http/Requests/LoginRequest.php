<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(){ return true; }

    public function rules()
    {
        return [
            'email' => 'required|email',
            'senha' => 'required|string|min:6',
            'lembrar' => 'nullable|boolean',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('senha')) {
            $this->merge(['password' => $this->input('senha')]);
        }
    }
}
