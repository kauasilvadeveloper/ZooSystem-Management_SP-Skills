<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAnimalRequest extends FormRequest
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
            "description" => "required|max:250",
            "size" => "required|numeric|decimal:0,2",
            "weight" => "required|numeric|decimal:0,2",
            "status_id" => "required",
            "removed_pictures" => "nullable|array|max:5",
            "images" => "nullable|array|max:5",
            "images.*" => "nullable|image",
        ];
    }
}
