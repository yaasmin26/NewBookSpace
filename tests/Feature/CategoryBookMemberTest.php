<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryBookMemberTest extends TestCase
{
    use RefreshDatabase;

    private const VALID_ONE_PIXEL_PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    private function createUsersAndTokens(): array
    {
        $admin = User::factory()->create([
            'name' => 'Admin BookSpace',
            'username' => 'admin_crud',
            'email' => 'admin.crud@bookspace.test',
            'password' => Hash::make('AdminPass#123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $user = User::factory()->create([
            'name' => 'Member User',
            'username' => 'member_crud',
            'email' => 'user.crud@bookspace.test',
            'password' => Hash::make('UserPass#123'),
            'role' => User::ROLE_USER,
        ]);

        $adminToken = auth('api')->login($admin);
        $this->resetJwtGuard();

        $userToken = auth('api')->login($user);
        $this->resetJwtGuard();

        return [$admin, $user, $adminToken, $userToken];
    }

    private function fakePng(string $filename = 'cover.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $filename,
            base64_decode(self::VALID_ONE_PIXEL_PNG_BASE64)
        );
    }

    private function resetJwtGuard(): void
    {
        auth('api')->unsetToken();
        $this->app['auth']->forgetGuards();
    }

    public function test_public_can_list_and_show_categories_while_mutations_require_admin(): void
    {
        [, , $adminToken, $userToken] = $this->createUsersAndTokens();

        $novel = Category::create(['category_name' => 'Novel', 'description' => 'Fiksi']);
        Category::create(['category_name' => 'Teknologi', 'description' => 'Software']);

        $this->getJson('/api/categories?search=Nov')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.category_name', 'Novel');

        $this->getJson("/api/categories/{$novel->id}")
            ->assertOk()
            ->assertJsonPath('data.category_name', 'Novel');

        // Guest blocked
        $this->postJson('/api/categories', ['category_name' => 'Komik'])->assertUnauthorized();

        // User blocked
        $this->withHeader('Authorization', 'Bearer ' . $userToken)
            ->postJson('/api/categories', ['category_name' => 'Komik'])
            ->assertForbidden();

        $this->resetJwtGuard();

        // Admin CRUD
        $created = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->postJson('/api/categories', [
                'category_name' => 'Komik',
                'description' => 'Cerita bergambar',
            ]);

        $created->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.category_name', 'Komik');

        $categoryId = $created->json('data.id');

        // Duplicate name (including case-insensitive) rejected
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->postJson('/api/categories', ['category_name' => 'komik'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['category_name']);

        // Update
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->putJson("/api/categories/{$categoryId}", [
                'category_name' => 'Komik & Manga',
                'description' => 'Update deskripsi',
            ])
            ->assertOk()
            ->assertJsonPath('data.category_name', 'Komik & Manga');

        // Delete blocked if category has books + list books by category via Eloquent relationship
        Book::create([
            'category_id' => $categoryId,
            'title' => 'Manga Vol 1',
            'author' => 'Penulis A',
            'total_stock' => 3,
            'available_stock' => 3,
        ]);

        Book::create([
            'category_id' => $novel->id,
            'title' => 'Novel Lainnya',
            'author' => 'Penulis B',
            'total_stock' => 2,
            'available_stock' => 2,
        ]);

        $this->getJson("/api/categories/{$categoryId}/books")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('category.category_name', 'Komik & Manga')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Manga Vol 1');

        $this->getJson("/api/categories/{$categoryId}?include_books=true")
            ->assertOk()
            ->assertJsonPath('data.books_count', 1)
            ->assertJsonCount(1, 'data.books')
            ->assertJsonPath('data.books.0.title', 'Manga Vol 1');

        $this->get('/categories')
            ->assertOk()
            ->assertSee('BookSpace — Kategori Buku')
            ->assertSee('category-name');

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->deleteJson("/api/categories/{$categoryId}")
            ->assertStatus(409)
            ->assertJsonPath('success', false);

        // Delete category without books (remove temporary novel book first)
        Book::where('category_id', $novel->id)->delete();

        // Delete empty category succeeds
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->deleteJson("/api/categories/{$novel->id}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('categories', ['id' => $novel->id]);
    }

    public function test_book_crud_and_laravel_storage_cover_upload_replace_and_delete(): void
    {
        Storage::fake('public');

        [, , $adminToken, $userToken] = $this->createUsersAndTokens();
        $category = Category::create(['category_name' => 'Teknologi']);

        // Guest & User cannot create books
        $this->postJson('/api/books', ['title' => 'Test'])->assertUnauthorized();

        $this->withHeader('Authorization', 'Bearer ' . $userToken)
            ->postJson('/api/books', ['title' => 'Test'])
            ->assertForbidden();

        $this->resetJwtGuard();

        // Validation: available_stock > total_stock rejected
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->postJson('/api/books', [
                'category_id' => $category->id,
                'title' => 'Invalid Stock Book',
                'author' => 'Author',
                'total_stock' => 2,
                'available_stock' => 5,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['available_stock']);

        // Validation: non-image file and dangerous extension rejected
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->post('/api/books', [
                'category_id' => $category->id,
                'title' => 'Invalid File Book',
                'author' => 'Author',
                'total_stock' => 2,
                'cover_image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cover_image']);

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->post('/api/books', [
                'category_id' => $category->id,
                'title' => 'Dangerous PHP Upload',
                'author' => 'Author',
                'total_stock' => 2,
                'cover_image' => UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1; ?>'),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cover_image']);

        // Validation: oversized image (> 2 MB) rejected
        $oversizedPng = base64_decode(self::VALID_ONE_PIXEL_PNG_BASE64) . str_repeat("\0", 2100 * 1024);
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->post('/api/books', [
                'category_id' => $category->id,
                'title' => 'Oversized Cover Book',
                'author' => 'Author',
                'total_stock' => 2,
                'cover_image' => UploadedFile::fake()->createWithContent('huge.png', $oversizedPng),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cover_image']);

        // Create book with valid cover image and unsafe original filename -> stored with safe UUID filename
        $createRes = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->post('/api/books', [
                'category_id' => $category->id,
                'title' => 'Laravel Beyond Basics',
                'author' => 'Tim BookSpace',
                'publisher' => 'Pustaka Kode',
                'publication_year' => 2025,
                'isbn' => '9786020000001',
                'description' => 'Panduan arsitektur aplikasi Laravel modern dan clean code.',
                'total_stock' => 5,
                'cover_image' => $this->fakePng('unsafe original name (1).png'),
            ], ['Accept' => 'application/json']);

        $createRes->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'Laravel Beyond Basics')
            ->assertJsonPath('data.description', 'Panduan arsitektur aplikasi Laravel modern dan clean code.')
            ->assertJsonPath('data.available_stock', 5);

        $bookId = $createRes->json('data.id');
        $firstCover = $createRes->json('data.cover_image');
        $firstCoverUrl = $createRes->json('data.cover_url');
        $this->assertNotNull($firstCover);
        $this->assertStringNotContainsString('unsafe', $firstCover);
        $this->assertMatchesRegularExpression('/^covers\/[0-9a-f-]{36}\.png$/', $firstCover);
        $this->assertStringEndsWith('/storage/' . $firstCover, (string) $firstCoverUrl);
        Storage::disk('public')->assertExists($firstCover);

        // Public list, description search & show
        $this->getJson("/api/books?search=arsitektur&category_id={$category->id}&available_only=true")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $bookId);

        $this->getJson("/api/books/{$bookId}")
            ->assertOk()
            ->assertJsonPath('data.category.category_name', 'Teknologi')
            ->assertJsonPath('data.description', 'Panduan arsitektur aplikasi Laravel modern dan clean code.');

        // Update category, description, and stock WITHOUT uploading new cover -> old cover must remain
        $newCategory = Category::create(['category_name' => 'Pemrograman']);
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->putJson("/api/books/{$bookId}", [
                'category_id' => $newCategory->id,
                'description' => 'Deskripsi diperbarui tanpa mengganti cover.',
                'total_stock' => 8,
                'available_stock' => 6,
            ])
            ->assertOk()
            ->assertJsonPath('data.category_id', $newCategory->id)
            ->assertJsonPath('data.category.category_name', 'Pemrograman')
            ->assertJsonPath('data.description', 'Deskripsi diperbarui tanpa mengganti cover.')
            ->assertJsonPath('data.total_stock', 8)
            ->assertJsonPath('data.available_stock', 6)
            ->assertJsonPath('data.cover_image', $firstCover);

        Storage::disk('public')->assertExists($firstCover);

        // Partial update rejecting available_stock > existing total_stock
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->putJson("/api/books/{$bookId}", [
                'available_stock' => 10,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['available_stock']);

        // Replace cover via POST /api/books/{id}
        $updateRes = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->post("/api/books/{$bookId}", [
                'title' => 'Laravel Beyond Basics (Rev 2)',
                'cover_image' => $this->fakePng('cover2.png'),
            ], ['Accept' => 'application/json']);

        $updateRes->assertOk()
            ->assertJsonPath('data.title', 'Laravel Beyond Basics (Rev 2)');

        $secondCover = $updateRes->json('data.cover_image');
        $this->assertNotSame($firstCover, $secondCover);
        Storage::disk('public')->assertMissing($firstCover);
        Storage::disk('public')->assertExists($secondCover);

        // Replace cover via dedicated /cover endpoint
        $uploadCoverRes = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->post("/api/books/{$bookId}/cover", [
                'cover_image' => $this->fakePng('cover3.png'),
            ], ['Accept' => 'application/json']);

        $uploadCoverRes->assertOk();
        $thirdCover = $uploadCoverRes->json('data.cover_image');
        Storage::disk('public')->assertMissing($secondCover);
        Storage::disk('public')->assertExists($thirdCover);

        // Delete cover via dedicated endpoint
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->deleteJson("/api/books/{$bookId}/cover")
            ->assertOk()
            ->assertJsonPath('data.cover_image', null)
            ->assertJsonPath('data.cover_url', null);

        Storage::disk('public')->assertMissing($thirdCover);

        // Upload another cover then delete book -> stored cover deleted too
        $reupload = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->post("/api/books/{$bookId}/cover", [
                'cover_image' => $this->fakePng('cover4.png'),
            ], ['Accept' => 'application/json'])
            ->assertOk();

        $fourthCover = $reupload->json('data.cover_image');
        Storage::disk('public')->assertExists($fourthCover);

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->deleteJson("/api/books/{$bookId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('books', ['id' => $bookId]);
        Storage::disk('public')->assertMissing($fourthCover);
    }

    public function test_delete_book_and_member_blocked_when_loans_exist(): void
    {
        Storage::fake('public');

        [$admin, $user, $adminToken] = $this->createUsersAndTokens();
        $category = Category::create(['category_name' => 'Sains']);
        $coverPath = $this->fakePng('locked.png')->store('covers', 'public');

        $book = Book::create([
            'category_id' => $category->id,
            'title' => 'Fisika Modern',
            'author' => 'Dr. Sains',
            'cover_image' => $coverPath,
            'total_stock' => 3,
            'available_stock' => 2,
        ]);

        $member = Member::create([
            'user_id' => $user->id,
            'member_code' => 'MBR-260099',
            'name' => $user->name,
            'email' => $user->email,
        ]);

        Loan::create([
            'member_id' => $member->id,
            'book_id' => $book->id,
            'user_id' => $admin->id,
            'loan_date' => '2026-12-01',
            'due_date' => '2026-12-08',
            'status' => 'borrowed',
        ]);

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->deleteJson("/api/books/{$book->id}")
            ->assertStatus(409);

        Storage::disk('public')->assertExists($coverPath);

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->deleteJson("/api/members/{$member->id}")
            ->assertStatus(409);

        // Even when member has loans, admin can deactivate & reactivate them safely
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->patchJson("/api/members/{$member->id}/status", ['status' => 'inactive'])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'inactive');

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->patchJson("/api/members/{$member->id}/status", ['status' => 'active'])
            ->assertOk()
            ->assertJsonPath('data.status', 'active');
    }

    public function test_books_pagination_and_web_ui_page_renders_with_categories(): void
    {
        $category = Category::create(['category_name' => 'Teknologi']);

        foreach (range(1, 5) as $index) {
            Book::create([
                'category_id' => $category->id,
                'title' => "Buku Test {$index}",
                'author' => 'Penulis Test',
                'description' => "Deskripsi buku ke-{$index}",
                'total_stock' => 3,
                'available_stock' => 3,
            ]);
        }

        $this->getJson('/api/books?per_page=2&page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.total', 5)
            ->assertJsonPath('meta.last_page', 3);

        $this->get('/books')
            ->assertOk()
            ->assertSee('BookSpace — Koleksi Buku')
            ->assertSee('Teknologi')
            ->assertSee('book-description')
            ->assertSee('book-cover');
    }

    public function test_unauthenticated_and_non_admin_requests_are_blocked_across_all_protected_endpoints(): void
    {
        [, , $adminToken, $userToken] = $this->createUsersAndTokens();
        $category = Category::create(['category_name' => 'Bisnis']);
        $book = Book::create([
            'category_id' => $category->id,
            'title' => 'Startup Guide',
            'author' => 'Founder',
            'total_stock' => 4,
            'available_stock' => 4,
        ]);
        $member = Member::create([
            'member_code' => 'MBR-260123',
            'name' => 'Anggota Uji',
            'email' => 'anggota.uji@bookspace.test',
        ]);

        // 17. Akses API tanpa token -> 401 Unauthorized
        $this->postJson('/api/categories', ['category_name' => 'Baru'])->assertUnauthorized();
        $this->putJson("/api/categories/{$category->id}", ['category_name' => 'Edit'])->assertUnauthorized();
        $this->deleteJson("/api/categories/{$category->id}")->assertUnauthorized();

        $this->postJson('/api/books', ['title' => 'Baru'])->assertUnauthorized();
        $this->putJson("/api/books/{$book->id}", ['title' => 'Edit'])->assertUnauthorized();
        $this->postJson("/api/books/{$book->id}/cover")->assertUnauthorized();
        $this->deleteJson("/api/books/{$book->id}/cover")->assertUnauthorized();
        $this->deleteJson("/api/books/{$book->id}")->assertUnauthorized();

        $this->getJson('/api/members')->assertUnauthorized();
        $this->postJson('/api/members', ['name' => 'Baru'])->assertUnauthorized();
        $this->getJson("/api/members/{$member->id}")->assertUnauthorized();
        $this->putJson("/api/members/{$member->id}", ['name' => 'Edit'])->assertUnauthorized();
        $this->patchJson("/api/members/{$member->id}/status", ['status' => 'inactive'])->assertUnauthorized();
        $this->deleteJson("/api/members/{$member->id}")->assertUnauthorized();

        // 18. Akses dengan token role user -> 403 Forbidden pada endpoint admin
        $userHeaders = ['Authorization' => 'Bearer ' . $userToken, 'Accept' => 'application/json'];

        $this->withHeaders($userHeaders)->postJson('/api/categories', ['category_name' => 'Baru'])->assertForbidden();
        $this->withHeaders($userHeaders)->putJson("/api/categories/{$category->id}", ['category_name' => 'Edit'])->assertForbidden();
        $this->withHeaders($userHeaders)->deleteJson("/api/categories/{$category->id}")->assertForbidden();

        $this->withHeaders($userHeaders)->postJson('/api/books', ['title' => 'Baru'])->assertForbidden();
        $this->withHeaders($userHeaders)->putJson("/api/books/{$book->id}", ['title' => 'Edit'])->assertForbidden();
        $this->withHeaders($userHeaders)->post("/api/books/{$book->id}/cover", ['cover_image' => $this->fakePng()], $userHeaders)->assertForbidden();
        $this->withHeaders($userHeaders)->deleteJson("/api/books/{$book->id}/cover")->assertForbidden();
        $this->withHeaders($userHeaders)->deleteJson("/api/books/{$book->id}")->assertForbidden();

        $this->withHeaders($userHeaders)->getJson('/api/members')->assertForbidden();
        $this->withHeaders($userHeaders)->postJson('/api/members', ['name' => 'Baru'])->assertForbidden();
        $this->withHeaders($userHeaders)->getJson("/api/members/{$member->id}")->assertForbidden();
        $this->withHeaders($userHeaders)->putJson("/api/members/{$member->id}", ['name' => 'Edit'])->assertForbidden();
        $this->withHeaders($userHeaders)->patchJson("/api/members/{$member->id}/status", ['status' => 'inactive'])->assertForbidden();
        $this->withHeaders($userHeaders)->deleteJson("/api/members/{$member->id}")->assertForbidden();

        $this->resetJwtGuard();

        // 15 & 16. Admin token: invalid file upload on /cover rejected 422, missing resource returns 404 JSON
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->post("/api/books/{$book->id}/cover", [
                'cover_image' => UploadedFile::fake()->createWithContent('bad.php', '<?php phpinfo(); ?>'),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cover_image']);

        $this->getJson('/api/books/999999')->assertNotFound();
        $this->getJson('/api/categories/999999')->assertNotFound();
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->getJson('/api/members/999999')
            ->assertNotFound();
    }

    public function test_member_crud_enforces_admin_only_and_auto_generates_code(): void
    {
        [, , $adminToken, $userToken] = $this->createUsersAndTokens();

        // Guest & User blocked from members endpoint
        $this->getJson('/api/members')->assertUnauthorized();

        $this->withHeader('Authorization', 'Bearer ' . $userToken)
            ->getJson('/api/members')
            ->assertForbidden();

        $this->resetJwtGuard();

        // Create member without member_code -> auto-generated
        $createRes = $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->postJson('/api/members', [
                'name' => 'Siti Aminah',
                'email' => 'siti@bookspace.test',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 10',
            ]);

        $createRes->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Siti Aminah')
            ->assertJsonPath('data.status', 'active');

        $memberId = $createRes->json('data.id');
        $memberCode = $createRes->json('data.member_code');
        $this->assertStringStartsWith('MBR-', $memberCode);

        // List with search by name and email + filter by status
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->getJson('/api/members?search=Siti&status=active')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.member_code', $memberCode);

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->getJson('/api/members?search=siti@bookspace.test')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $memberId);

        // Web UI renders without leaking member personal data in server HTML
        $this->get('/members')
            ->assertOk()
            ->assertSee('BookSpace — Pengelolaan Anggota')
            ->assertDontSee('siti@bookspace.test')
            ->assertDontSee('081234567890');

        // User role cannot toggle status
        $this->resetJwtGuard();
        $this->withHeader('Authorization', 'Bearer ' . $userToken)
            ->patchJson("/api/members/{$memberId}/status", ['status' => 'inactive'])
            ->assertForbidden();

        $this->resetJwtGuard();

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->getJson("/api/members/{$memberId}")
            ->assertOk()
            ->assertJsonPath('data.email', 'siti@bookspace.test');

        // Update
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->putJson("/api/members/{$memberId}", [
                'phone' => '089876543210',
                'address' => 'Jl. Sudirman No. 20',
            ])
            ->assertOk()
            ->assertJsonPath('data.phone', '089876543210');

        // Deactivate and filter by inactive
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->patchJson("/api/members/{$memberId}/status", ['status' => 'inactive'])
            ->assertOk()
            ->assertJsonPath('data.status', 'inactive');

        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->getJson('/api/members?status=inactive')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $memberId);

        // Delete
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->deleteJson("/api/members/{$memberId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('members', ['id' => $memberId]);
    }
}
