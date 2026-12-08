<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        foreach (['member_code', 'name', 'email', 'phone', 'address'] as $field) {
            if ($this->has($field) && is_string($this->input($field))) {
                $trimmed = trim($this->input($field));
                if ($field === 'email' && $trimmed !== '') {
                    $trimmed = strtolower($trimmed);
                }

                $data[$field] = ($trimmed === '' && $field !== 'name') ? null : $trimmed;
            }
        }

        if ($this->has('user_id') && $this->input('user_id') === '') {
            $data['user_id'] = null;
        }

        if (! empty($data)) {
            $this->merge($data);
        }
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id', Rule::unique('members', 'user_id')],
            'member_code' => ['nullable', 'string', 'max:20', Rule::unique('members', 'member_code')],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'string', 'email', 'max:100', Rule::unique('members', 'email')],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:active,inactive'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.integer' => 'ID user harus berupa angka.',
            'user_id.exists' => 'User yang dipilih tidak ditemukan.',
            'user_id.unique' => 'User ini sudah terhubung dengan data anggota lain.',
            'member_code.required' => 'Kode anggota wajib diisi.',
            'member_code.max' => 'Kode anggota maksimal 20 karakter.',
            'member_code.unique' => 'Kode anggota sudah terdaftar.',
            'name.required' => 'Nama anggota wajib diisi.',
            'name.max' => 'Nama anggota maksimal 100 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email anggota sudah terdaftar.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'status.in' => 'Status anggota harus bernilai active atau inactive.',
        ];
    }
}
