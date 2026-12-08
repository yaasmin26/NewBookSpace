<?php

namespace App\Http\Requests\Book;

use App\Models\Book;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateBookRequest extends StoreBookRequest
{
    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $book = $this->route('book');
        $bookId = $book instanceof Book ? $book->getKey() : $book;
        $maxYear = (int) date('Y') + 1;

        return [
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'title' => ['sometimes', 'required', 'string', 'max:200'],
            'author' => ['sometimes', 'required', 'string', 'max:100'],
            'publisher' => ['nullable', 'string', 'max:100'],
            'publication_year' => ['nullable', 'integer', 'min:1901', "max:{$maxYear}"],
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($bookId)],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', ...self::COVER_IMAGE_RULES],
            'remove_cover' => ['sometimes', 'boolean'],
            'total_stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'available_stock' => ['sometimes', 'required', 'integer', 'min:0'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['total_stock', 'available_stock'])) {
                return;
            }

            $book = $this->route('book');
            if (! $book instanceof Book) {
                return;
            }

            $effectiveTotal = $this->has('total_stock')
                ? (int) $this->input('total_stock')
                : (int) $book->total_stock;

            $effectiveAvailable = $this->has('available_stock')
                ? (int) $this->input('available_stock')
                : (int) $book->available_stock;

            if ($effectiveAvailable > $effectiveTotal) {
                $validator->errors()->add(
                    'available_stock',
                    'Stok tersedia tidak boleh melebihi total stok.'
                );
            }
        });
    }
}
