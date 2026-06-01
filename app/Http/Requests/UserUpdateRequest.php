<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id') ?? $this->route('user')?->id ?? null;

        return [
            'nome' => 'sometimes|required|string|min:3|max:120',
            'email' => [
                'sometimes','required','email','max:150',
                Rule::unique('users','email')->ignore($id)
            ],
            'documento' => [
                'sometimes','required','string','min:11','max:18',
                Rule::unique('users','documento')->ignore($id)
            ],
            'endereco' => 'sometimes|required|string|min:5|max:255',
            'telefone' => 'sometimes|required|string|min:10|max:20',
            'senha' => 'sometimes|nullable|string|min:8|max:255',
            'role' => 'sometimes|required|in:admin,catador,gerador',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('senha')) {
            $this->merge(['password' => $this->input('senha')]);
        }
    }
}
