<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchPropertyRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'price' => ['numeric', 'gte:0', 'nullable'], // 'gte:0' supérieur ou égal à 0, 'nullable' ce n'est pas nécessaire d'avoir cette valeur pour que mon url fonctionne
            'surface' => ['numeric', 'gte:0', 'nullable'],
            'rooms' => ['numeric', 'gte:0', 'nullable'],
            'title' => ['string', 'nullable']
        ];
    }
}
