<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class BlogFilterRequest extends FormRequest
{
    /**
     * Determine si un utilisateur a le droit ou non d'acceder à une requête
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Va renvoyer un tableau qui va permettre de définir les règles de validations
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|min:2|max:10',
            'slug' => ['required', 'regex:/^[a-z0-9\-]+$/']
        ];
    }

    /**
     * Permet de préparer les données avant la validation
     * @return void
     */
    protected function prepareForValidation()
    {
        // Si on veut générer un slug à la volé
        $this->merge([
            'slug' => $this->input('slug') ?: Str::slug($this->input('title'))
        ]);
    }
}
