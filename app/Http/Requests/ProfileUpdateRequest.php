<?php

namespace App\Http\Requests;

use App\Models\Kota;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'nim' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:20', Rule::unique(User::class)->ignore($this->user()->id)],
            'prodi' => ['nullable', 'string', Rule::in(config('akademik.prodi'))],
            'kota' => ['nullable', 'string', Rule::in(array_keys(Kota::peta()))],
            'kampus' => ['nullable', 'string', Rule::in(Kota::peta()[(string) $this->input('kota', '')] ?? [])],
        ];
    }

    /**
     * Pesan kesalahan validasi khusus.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nim.regex' => 'NIM hanya boleh berisi angka.',
        ];
    }
}
