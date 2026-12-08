<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Requests\Book\UploadBookCoverRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Services\BookCoverStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class BookController extends Controller
{
    use ApiResponse;

    private const ALLOWED_SORT_COLUMNS = [
        'id',
        'title',
        'author',
        'publication_year',
        'available_stock',
        'created_at',
    ];

    public function __construct(private readonly BookCoverStorageService $coverStorage)
    {
    }

    /**
     * List books with optional search, category filter, stock filter, sorting, and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $availableOnly = filter_var($request->query('available_only', false), FILTER_VALIDATE_BOOLEAN);

        $sortBy = (string) $request->query('sort_by', 'created_at');
        if (! in_array($sortBy, self::ALLOWED_SORT_COLUMNS, true)) {
            $sortBy = 'created_at';
        }
        $sortDir = strtolower((string) $request->query('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $books = Book::query()
            ->with('category:id,category_name')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('publisher', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categoryId !== null && $categoryId !== '', function ($q) use ($categoryId): void {
                $q->where('category_id', (int) $categoryId);
            })
            ->when($availableOnly, fn ($q) => $q->where('available_stock', '>', 0))
            ->orderBy($sortBy, $sortDir)
            ->paginate($this->resolvePerPage($request));

        return $this->paginatedResponse($books, BookResource::class, 'Daftar buku berhasil diambil.');
    }

    /**
     * Create a new book with optional cover image upload (Admin only).
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        Gate::authorize('manage-books');

        $data = $request->validated();
        if (! array_key_exists('available_stock', $data) || $data['available_stock'] === null) {
            $data['available_stock'] = $data['total_stock'];
        }

        $uploadedPath = null;
        if ($request->hasFile('cover_image')) {
            $uploadedPath = $this->coverStorage->store($request->file('cover_image'));
            $data['cover_image'] = $uploadedPath;
        }

        try {
            $book = Book::create($data);
        } catch (Throwable $e) {
            // Avoid leaving orphaned files in storage when database insert fails.
            $this->coverStorage->delete($uploadedPath);
            throw $e;
        }

        $book->load('category:id,category_name');

        return $this->successResponse(
            (new BookResource($book))->resolve(),
            'Buku berhasil ditambahkan.',
            Response::HTTP_CREATED
        );
    }

    /**
     * Show a single book with its category.
     */
    public function show(Book $book): JsonResponse
    {
        $book->load('category:id,category_name');

        return $this->successResponse(
            (new BookResource($book))->resolve(),
            'Detail buku berhasil diambil.'
        );
    }

    /**
     * Update an existing book, optionally replacing or removing its cover image (Admin only).
     */
    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        Gate::authorize('manage-books');

        $data = $request->validated();
        $removeCover = (bool) ($data['remove_cover'] ?? false);
        unset($data['remove_cover'], $data['cover_image']);

        $oldCover = $book->cover_image;
        $newCover = null;

        if ($request->hasFile('cover_image')) {
            $newCover = $this->coverStorage->store($request->file('cover_image'));
            $data['cover_image'] = $newCover;
        } elseif ($removeCover) {
            $data['cover_image'] = null;
        }

        try {
            $book->update($data);
        } catch (Throwable $e) {
            $this->coverStorage->delete($newCover);
            throw $e;
        }

        if ($newCover !== null || $removeCover) {
            $this->coverStorage->delete($oldCover);
        }

        $book->load('category:id,category_name');

        return $this->successResponse(
            (new BookResource($book))->resolve(),
            'Data buku berhasil diperbarui.'
        );
    }

    /**
     * Upload or replace only the cover image of a book (Admin only).
     */
    public function uploadCover(UploadBookCoverRequest $request, Book $book): JsonResponse
    {
        Gate::authorize('manage-books');

        $oldCover = $book->cover_image;
        $newCover = $this->coverStorage->store($request->file('cover_image'));

        try {
            $book->update(['cover_image' => $newCover]);
        } catch (Throwable $e) {
            $this->coverStorage->delete($newCover);
            throw $e;
        }

        $this->coverStorage->delete($oldCover);
        $book->load('category:id,category_name');

        return $this->successResponse(
            (new BookResource($book))->resolve(),
            'Sampul buku berhasil diunggah.'
        );
    }

    /**
     * Remove the cover image of a book from storage (Admin only).
     */
    public function destroyCover(Book $book): JsonResponse
    {
        Gate::authorize('manage-books');

        $oldCover = $book->cover_image;
        if ($oldCover) {
            $book->update(['cover_image' => null]);
            $this->coverStorage->delete($oldCover);
        }

        $book->load('category:id,category_name');

        return $this->successResponse(
            (new BookResource($book))->resolve(),
            'Sampul buku berhasil dihapus.'
        );
    }

    /**
     * Delete a book and its stored cover image when it has no loans (Admin only).
     */
    public function destroy(Book $book): JsonResponse
    {
        Gate::authorize('manage-books');

        if ($book->loans()->exists()) {
            return $this->errorResponse(
                'Buku tidak dapat dihapus karena masih memiliki riwayat peminjaman.',
                Response::HTTP_CONFLICT
            );
        }

        $coverPath = $book->cover_image;
        $book->delete();
        $this->coverStorage->delete($coverPath);

        return $this->successResponse(null, 'Buku berhasil dihapus.');
    }
}
