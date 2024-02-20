<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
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
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'status' => 'required',
            'author_id' => 'required',
            'category_id' => 'required',
            'stock' => 'required|integer|min:0',
            'published_at' => 'nullable',
            'pdf' => 'required|file|mimes:pdf',
            'image' => 'required|image|mimes:png,jpg,jpeg',
            'promotion' => 'nullable',
            'discount' => [
                Rule::requiredIf(function () {
                    if (!empty($this->promotion)) {
                        return true;
                    }
                    return false;
                }),
                'nullable',
                'integer',
                'digits_between:1,100',
            ],
            'pages' => 'required|integer|min:1',
            'language' => 'required',
            'description' => 'required',
            'dimension' => 'nullable',
        ];
    }
}
