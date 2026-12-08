<?php

namespace App\Http\Requests\Category;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        if ($this->has('category_name') && is_string($this->input('category_name'))) {
            $data['category_name'] = trim($this->input('category_name'));
        }

        if ($this->has('description') && is_string($this->input('description'))) {
            $trimmed = trim($this->input('description'));
            $data['description'] = $trimmed === '' ? null : $trimmed;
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
            'category_name' => ['required', 'string', 'max:100', Rule::unique('categories', 'category_name')],
            'description' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_name.required' => 'Nama kategori wajib diisi.',
            'category_name.string' => 'Nama kategori harus berupa teks.',
            'category_name.max' => 'Nama kategori maksimal 100 karakter.',
            'category_name.unique' => 'Nama kategori sudah terdaftar.',
            'description.string' => 'Deskripsi kategori harus berupa teks.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $this->validateUniqueCaseInsensitive($validator);
    }

    protected function validateUniqueCaseInsensitive(Validator $validator, mixed $ignoreId = null): void
    {
        $validator->after(function (Validator $validator) use ($ignoreId): void {
            if ($validator->errors()->has('category_name') || ! $this->filled('category_name')) {
                return;
            }

            $normalized = mb_strtolower(trim((string) $this->input('category_name')));
            $exists = Category::query()
                ->whereRaw('LOWER(category_name) = ?', [$normalized])
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists();

            if ($exists) {
                $validator->errors()->add('category_name', 'Nama kategori sudah terdaftar.');
            }
        });
    }
}
