<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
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
            
            'current_password' => [
                'required',
                'string',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
            ],

            'password_confirmation' => [
                'required',
                'string',
            ],

        ];
    }

    public function messages(): array
    {
        return [

            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.string' => 'Password lama tidak valid.',

            'password.required' => 'Password baru wajib diisi.',
            'password.string' => 'Password baru tidak valid.',
            'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
            'password.max' => 'Password baru maksimal terdiri dari 255 karakter.',

            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'password_confirmation.string' => 'Konfirmasi password tidak valid.', 
        ];
    }

    public function attributes(): array
    {
        return [

            'current_password' => 'Password Lama',
            'Password' => 'Password Baru',
            'password_confirmation' => 'Konfirmasi Password Baru',
        ];
    }
}
