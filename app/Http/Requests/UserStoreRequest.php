<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nome' => 'required|string|min:3|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'documento' => 'required|string|min:11|max:18|unique:users,documento',
            'endereco' => 'required|string|min:5|max:255',
            'telefone' => 'required|string|min:10|max:20',
            'senha' => 'required|string|min:8|max:255',
            'role' => 'required|in:admin,catador,gerador',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('senha')) {
            $this->merge(['password' => $this->input('senha')]);
        }
    }
}
