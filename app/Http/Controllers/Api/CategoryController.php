<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\BookResource;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends Controller
{
    use ApiResponse;

    /**
     * List categories with optional search and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));

        $query = Category::query()
            ->withCount('books')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('category_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('category_name');

        $categories = $query->paginate($this->resolvePerPage($request));

        return $this->paginatedResponse($categories, CategoryResource::class, 'Daftar kategori berhasil diambil.');
    }

    /**
     * Create a new book category (Admin only).
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        Gate::authorize('manage-categories');

        $category = Category::create($request->validated());
        $category->loadCount('books');

        return $this->successResponse(
            (new CategoryResource($category))->resolve(),
            'Kategori berhasil ditambahkan.',
            Response::HTTP_CREATED
        );
    }

    /**
     * Show a single category along with its book count (and optional books preview).
     */
    public function show(Request $request, Category $category): JsonResponse
    {
        $category->loadCount('books');

        if (filter_var($request->query('include_books', false), FILTER_VALIDATE_BOOLEAN)) {
            $category->load(['books' => fn ($q) => $q->with('category:id,category_name')->orderBy('title')]);
        }

        return $this->successResponse(
            (new CategoryResource($category))->resolve(),
            'Detail kategori berhasil diambil.'
        );
    }

    /**
     * List books belonging to a specific category using Eloquent relationship.
     */
    public function books(Request $request, Category $category): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $availableOnly = filter_var($request->query('available_only', false), FILTER_VALIDATE_BOOLEAN);

        $books = $category->books()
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
            ->when($availableOnly, fn ($q) => $q->where('available_stock', '>', 0))
            ->orderBy('title')
            ->paginate($this->resolvePerPage($request));

        return $this->paginatedResponse(
            $books,
            BookResource::class,
            "Daftar buku pada kategori {$category->category_name} berhasil diambil.",
            [
                'category' => [
                    'id' => $category->id,
                    'category_name' => $category->category_name,
                    'description' => $category->description,
                ],
            ]
        );
    }

    /**
     * Update an existing category (Admin only).
     */
    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        Gate::authorize('manage-categories');

        $category->update($request->validated());
        $category->loadCount('books');

        return $this->successResponse(
            (new CategoryResource($category))->resolve(),
            'Kategori berhasil diperbarui.'
        );
    }

    /**
     * Delete a category when no books reference it (Admin only).
     */
    public function destroy(Category $category): JsonResponse
    {
        Gate::authorize('manage-categories');

        if ($category->books()->exists()) {
            return $this->errorResponse(
                'Kategori tidak dapat dihapus karena masih digunakan oleh data buku.',
                Response::HTTP_CONFLICT
            );
        }

        $category->delete();

        return $this->successResponse(null, 'Kategori berhasil dihapus.');
    }
}
