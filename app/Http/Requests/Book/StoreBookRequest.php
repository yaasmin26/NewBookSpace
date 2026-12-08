<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
{
    /**
     * Shared validation constraints for uploaded cover images.
     *
     * @var list<string>
     */
    public const COVER_IMAGE_RULES = [
        'image',
        'mimes:jpg,jpeg,png,webp',
        'extensions:jpg,jpeg,png,webp',
        'max:2048',
    ];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        foreach (['title', 'author', 'publisher', 'isbn', 'description'] as $field) {
            if ($this->has($field) && is_string($this->input($field))) {
                $trimmed = trim($this->input($field));
                $data[$field] = ($trimmed === '' && in_array($field, ['publisher', 'isbn', 'description'], true))
                    ? null
                    : $trimmed;
            }
        }

        if ($this->has('publication_year') && $this->input('publication_year') === '') {
            $data['publication_year'] = null;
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
        $maxYear = (int) date('Y') + 1;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:100'],
            'publisher' => ['nullable', 'string', 'max:100'],
            'publication_year' => ['nullable', 'integer', 'min:1901', "max:{$maxYear}"],
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('books', 'isbn')],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', ...self::COVER_IMAGE_RULES],
            'total_stock' => ['required', 'integer', 'min:0'],
            'available_stock' => ['nullable', 'integer', 'min:0', 'lte:total_stock'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori buku wajib dipilih.',
            'category_id.integer' => 'ID kategori harus berupa angka.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'title.required' => 'Judul buku wajib diisi.',
            'title.max' => 'Judul buku maksimal 200 karakter.',
            'author.required' => 'Penulis buku wajib diisi.',
            'author.max' => 'Nama penulis maksimal 100 karakter.',
            'publisher.max' => 'Nama penerbit maksimal 100 karakter.',
            'publication_year.integer' => 'Tahun terbit harus berupa angka.',
            'publication_year.min' => 'Tahun terbit minimal 1901.',
            'publication_year.max' => 'Tahun terbit tidak valid.',
            'isbn.max' => 'ISBN maksimal 20 karakter.',
            'isbn.unique' => 'ISBN sudah terdaftar pada buku lain.',
            'description.string' => 'Deskripsi buku harus berupa teks.',
            'cover_image.image' => 'File sampul harus berupa gambar yang valid.',
            'cover_image.mimes' => 'Format sampul harus jpg, jpeg, png, atau webp.',
            'cover_image.extensions' => 'Ekstensi file sampul harus jpg, jpeg, png, atau webp.',
            'cover_image.max' => 'Ukuran file sampul maksimal 2 MB.',
            'total_stock.required' => 'Total stok wajib diisi.',
            'total_stock.integer' => 'Total stok harus berupa angka.',
            'total_stock.min' => 'Total stok tidak boleh kurang dari 0.',
            'available_stock.integer' => 'Stok tersedia harus berupa angka.',
            'available_stock.min' => 'Stok tersedia tidak boleh kurang dari 0.',
            'available_stock.lte' => 'Stok tersedia tidak boleh melebihi total stok.',
        ];
    }
}
