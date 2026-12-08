<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookCoverStorageService
{
    private const DISK = 'public';
    private const DIRECTORY = 'covers';
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Store a newly uploaded book cover image on the public disk using a safe UUID filename.
     */
    public function store(UploadedFile $file): string
    {
        $extension = strtolower((string) $file->extension());
        if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            $extension = 'png';
        }

        $safeName = Str::uuid()->toString() . '.' . $extension;

        return (string) Storage::disk(self::DISK)->putFileAs(self::DIRECTORY, $file, $safeName);
    }

    /**
     * Store a new cover image and delete the previous file if it exists.
     */
    public function replace(UploadedFile $file, ?string $oldPath): string
    {
        $newPath = $this->store($file);
        $this->delete($oldPath);

        return $newPath;
    }

    /**
     * Delete a cover image from the public disk when present.
     */
    public function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, self::DIRECTORY . '/')) {
            return;
        }

        if (Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    /**
     * Resolve the public URL for a stored cover image path.
     */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        return asset('storage/' . $normalized);
    }
}
