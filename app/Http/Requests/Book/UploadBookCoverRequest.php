<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class UploadBookCoverRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cover_image' => ['required', ...StoreBookRequest::COVER_IMAGE_RULES],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cover_image.required' => 'File sampul buku wajib diunggah.',
            'cover_image.image' => 'File sampul harus berupa gambar yang valid.',
            'cover_image.mimes' => 'Format sampul harus jpg, jpeg, png, atau webp.',
            'cover_image.extensions' => 'Ekstensi file sampul harus jpg, jpeg, png, atau webp.',
            'cover_image.max' => 'Ukuran file sampul maksimal 2 MB.',
        ];
    }
}
