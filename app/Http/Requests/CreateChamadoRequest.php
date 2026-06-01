<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateChamadoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'titulo' => 'required|string|min:3|max:150',
            'descricao' => 'nullable|string|max:2000',
            'material' => 'required|string|min:2|max:120',
            'peso' => 'nullable|numeric|min:0',
            'endereco' => 'required|string|min:5|max:255',
            'foto' => 'nullable|string|max:255',
            'data_coleta' => 'nullable|date',
        ];
    }
}