<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAnimalRequest extends FormRequest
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
            "name" => "required|string|unique:animals,name",
            "scientific_name" => "required|string|unique:animals,scientific_name",
            "description" => "required|string|max:250",
            "size" => "required|numeric|decimal:0,2",
            "weight" => "required|numeric|decimal:0,2",
            "feed_class_id" => "required|integer",
            "extinction_risk_id" => "required|integer",
            "status_id" => "required|integer",
            "category_id" => "required|integer",
            "images" => "required|array|max:5",
            "images.*" => "image|mimes:png,jpg,jpeg|max:4096",
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do animal é obrigatório.',
            'name.unique' => 'Este nome já está cadastrado.',

            'scientific_name.required' => 'O nome científico é obrigatório.',
            'scientific_name.unique' => 'Este nome científico já está cadastrado.',

            'description.required' => 'A descrição é obrigatória.',
            'description.max' => 'A descrição não pode ter mais de 250 caracteres.',

            'size.required' => 'O tamanho é obrigatório.',
            'size.numeric' => 'O tamanho deve ser um valor numérico.',
            'size.decimal' => 'O tamanho deve ter no máximo duas casas decimais.',

            'weight.required' => 'O peso é obrigatório.',
            'weight.numeric' => 'O peso deve ser um valor numérico.',
            'weight.decimal' => 'O peso deve ter no máximo duas casas decimais.',

            'feed_class_id.required' => 'A classe alimentar é obrigatória.',
            'feed_class_id.integer' => 'A classe alimentar selecionada é inválida.',

            'extinction_risk_id.required' => 'O risco de extinção é obrigatório.',
            'extinction_risk_id.integer' => 'O risco de extinção selecionado é inválido.',

            'status_id.required' => 'O status é obrigatório.',
            'status_id.integer' => 'O status selecionado é inválido.',

            'category_id.required' => 'A categoria é obrigatória.',
            'category_id.integer' => 'A categoria selecionada é inválida.',

            'images.required' => 'Envie pelo menos uma imagem.',
            'images.array' => 'O formato do envio das imagens é inválido.',
            'images.max' => 'Você só pode enviar no máximo 5 imagens.',

            'images.*.image' => 'O arquivo enviado deve ser uma imagem válida.',
            'images.*.mimes' => 'As imagens devem estar nos formatos: PNG, JPG ou JPEG.',
            'images.*.max' => 'Cada imagem não pode ultrapassar o tamanho máximo de 4MB.',
        ];
    }

}
