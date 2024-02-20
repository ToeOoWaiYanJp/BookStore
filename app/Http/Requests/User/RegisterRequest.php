<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'username' => 'required|min:5|regex:/\w+/',
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'unique:users,email|required',
            'password' => 'confirmed|required|min:8|max:16',
            'terms' =>'accepted'
        ];
    }
}
