<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge([
                'email' => Str::lower(trim($this->input('email'))),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'bail',
                'required',
                'string',
                'email',
                'max:255',
            ],

            'password' => [
                'bail',
                'required',
                'string',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email/Password yang anda gunakan tidak valid.',
            'email.email' => 'Email/Password yang anda gunakan tidak valid.',
            'email.max' => 'Email/Password yang anda gunakan tidak valid.',

            'password.required' => 'Email/Password yang anda gunakan tidak valid.',
            'password.max' => 'Email/Password yang anda gunakan tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => 'Email portofolio valid',
            'password' => 'Password',
            'remember' => 'Remember me',
        ];     
    }
}
