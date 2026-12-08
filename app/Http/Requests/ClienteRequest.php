<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome'      => ['required', 'min:3'],
            'documento' => ['required', 'regex:/^(\d{3}\.\d{3}\.\d{3}-\d{2}|\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2})$/'],
            'telefone'  => ['nullable', 'regex:/^\(\d{2}\) \d{4,5}-\d{4}$/'],
            'email'     => ['required', 'email'],
            'arquivo'   => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required'      => 'O Nome é obrigatório',
            'nome.min'           => 'O Nome deve ter pelo menos 3 caracteres',
            'documento.required' => 'O Documento (CPF ou CNPJ) é obrigatório',
            'documento.regex'    => 'Documento inválido: informe um CPF (000.000.000-00) ou CNPJ (00.000.000/0000-00) completo',
            'telefone.regex'     => 'Telefone inválido: use (67) 3333-1111 ou (67) 99999-8888',
            'email.required'     => 'O E-mail é obrigatório (a venda é enviada por e-mail)',
            'email.email'        => 'E-mail inválido',
            'arquivo.image'      => 'A foto deve ser uma imagem (jpg, png...)',
            'arquivo.max'        => 'A foto deve ter no máximo 2 MB',
        ];
    }
}
