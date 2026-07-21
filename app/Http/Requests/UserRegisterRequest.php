<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required|string|max:100",
            "email" => "required|email|unique:users,email|max:50",
            "password" => "required|string|max:16|confirmed",
        ];
    }

    public function messages()
    {
        return [
            "name.required" => "O campo nome é obrigatório",
            "name.string" => "Nome inválido",
            "name.max" => "O número máximo de caracteres é de 100",

            "email.required" => "O campo email é obrigatório",
            "email.email" => "O campo email deve ser um email válido",
            "email.unique" => "Esse e-mail já está cadastrado!",
            "email.max" => "O número máximo de caracteres é de 50",

            "password.required" => "O campo senha é obrigatório",
            "password.string" => "Senha inválida",
            "password.max" => "O número máximo de caracteres é de 16",
            "password.confirmed" => "As senhas são divergentes!",



        ];
    }
}
