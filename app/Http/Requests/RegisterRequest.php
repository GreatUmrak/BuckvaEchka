<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
    return [
        'login' => 'required|string|min:6|regex:/^[а-яА-ЯёЁa-zA-Z]+$/u|unique:users,login',
        'password' => 'required|string|min:6',
        'full_name' => 'required|string|regex:/^[а-яА-ЯёЁ\s]+$/u',
        'phone' => 'required|string|regex:/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/',
        'email' => 'required|email|unique:users,email',
    ];
    }
}
