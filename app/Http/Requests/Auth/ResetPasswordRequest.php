<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class ResetPasswordRequest extends FormRequest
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
            
            'token' => [
                'required',
                'string',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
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

            'token.required' => 'Token reset password tidak ditemukan.',
            'token.string' => 'Token reset password tidak valid.',

            'email.required' => 'Email wajib diisi.',
            'email.string' => 'Email tidak valid.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal terdiri atas 255 karakter.',

            'password.required' => 'Password baru wajib diisi.',
            'password.string' => 'Password baru tidak valid.',
            'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
            'password.max' => 'Password baru maksimal terdiri dari 255 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',

            'password_confirmed.required' => 'Konfirmasi password wajib diisi.',
            'password_confirmed.string' => 'Konfirmasi password tidak valid.',

        ];
    }

    public function attributes(): array
    {
        return [
            
            'token' => 'Token Reset Password',
            'email' => 'Email',
            'password' => 'Password Baru',
            'password_confirmation' => 'Konfirmasi Password Baru',
            
        ];
    }
}
