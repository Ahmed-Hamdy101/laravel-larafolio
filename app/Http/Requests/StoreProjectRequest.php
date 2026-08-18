<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'project_url' => 'required|string|max:255|url',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'skill_id' => 'required|exists:skills,id',
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Project name is required',
            'project_url.required' => 'Project URL is required',
            'project_url.url' => 'Project URL must be a valid URL',
            'image.required' => 'Project image is required',
            'image.image' => 'File must be an image',
            'skill_id.required' => 'Skill selection is required',
            'skill_id.exists' => 'Selected skill does not exist',
        ];
    }
}
