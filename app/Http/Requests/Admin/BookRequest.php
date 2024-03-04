<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;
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
            'categories' => 'required',
            'stock' => 'required|integer|min:0',
            'published_at' => 'nullable',
            'pdf' => [
                Rule::requiredIf(function () {
                    if (Route::is('admin.book.store')) {
                        return true;
                    }
                    return false;
                }),
                'nullable',
                'file',
                'mimes:pdf'
            ],
            'image' =>  [
                Rule::requiredIf(function () {
                    if (Route::is('admin.book.store')) {
                        return true;
                    }
                    return false;
                }),
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp'
            ],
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
                'min:1',
                'max:100'
            ],
            'pages' => 'required|integer|min:1',
            'language' => 'required',
            'description' => 'required',
            'dimension' => 'nullable',
        ];
    }
}
