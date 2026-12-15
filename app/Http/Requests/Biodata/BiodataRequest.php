<?php

namespace App\Http\Requests\Biodata;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BiodataRequest extends FormRequest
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
            'full_name' => [
                'required',
                'string',
                "regex:/^[a-zA-Z\s.,'-]+$/",
                'min:3',
                'max:100',
            ],

            'headline' => [
                'required',
                'string',
                'max:255',
            ],

            'short_bio' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'phone' => [
                'nullable',
                'string',
                'regex:/^62[0-9]{9,13}$/',
            ],

            'location' => [
                'nullable',
                'string',
                'max:100',
            ],

            'cv_file' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'full_name.regex' => 'Nama lengkap hanya boleh berisi huruf, spasi, dan tanda baca standar (titik, koma, tanda hubung, atau petik satu).',
            'full_name.min' => 'Nama lengkap minimal harus 3 karakter.',
            'full_name.max' => 'Nama lengkap maksimal 100 karakter.',

            'headline.required' => 'Headline wajib diisi.',
            'headline.max' => 'Headline maksimal 255 karakter.',

            'short_bio.required' => 'Ringkasan profil wajib diisi.',
            'short_bio.max' => 'Ringkasan profil maksimal 255 karakter.',

            'description.max' => 'Deskripsi maksimal 500 karakter.',

            'profile_photo.mimes' => 'Format file harus jpg, jpeg, png, atau webp.',
            'profile_photo.max' => 'Ukuran file maksimal 2MB.',

            'phone.regex' => 'Nomor telepon harus diawali dengan 62 dan hanya boleh berisi angka dan maksimal 15 karakter.',

            'location.string' => 'Alamat yang digunakan tidak valid.',
            'location.max' => 'Alamat maksimal ditulis 100 karakter.',

            'cv_file.mimes' => 'Format file yang digunakan harus pdf.',
            'cv_file.max' => 'Ukuran file maksimal 2MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'Nama Lengkap',
            'headline' => 'Headline',
            'short_bio' => 'Ringkasan Bio',
            'description' => 'Deskripsi',
            'profile_photo' => 'Foto Profil',
            'phone' => 'Nomor Telepon',
            'location' => 'Alamat',
            'cv_file' => 'File CV',
        ];
    }
}
