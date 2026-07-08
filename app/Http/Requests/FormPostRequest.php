<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FormPostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // -- On peut vérifier si l'utilisateur a le droit de faire les choses - return $this->user()->can('')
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
            'title' => 'required|min:8',
            'slug' => ['required', 'regex:/^[a-z0-9\-]+$/', Rule::unique('posts')->ignore($this->route()->parameter('post'))], // Ou .. ignore $this->post
            'content' => 'required',
            'category_id' => ['required', 'exists:categories,id'], // Existe dans la table categories, par contre il ne sera pas directement assoicié car je dois préciser dans 'Post' qu'il est dans la liste des $fillables
            'tags' => ['array', 'exists:tags,id', 'required'], // Ensuite dans 'update' - 'BlogController'
            'image' => ['image', 'max:2000'] // Max 2mo
        ];
    }

    /**
     * Permet de préparer les données avant la validation
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'slug' => $this->input('slug') ?: Str::slug($this->input('title')) // Si on veut générer un slug à la volé
        ]);
    }
}
