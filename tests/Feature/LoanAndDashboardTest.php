<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoanAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithMember(string $email, string $role = 'user', string $code = 'MBR-001'): array
    {
        $user = User::create([
            'name' => 'Test '.$role,
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);
        $user->forceFill(['role' => $role])->save();

        $member = Member::create([
            'user_id' => $user->id,
            'member_code' => $code,
            'name' => $user->name,
            'email' => $email,
            'status' => 'active',
        ]);

        return [$user, $member];
    }

    private function loginAs(string $email): string
    {
        $this->app['auth']->forgetGuards();

        $response = $this->postJson('/api/auth/login', [
            'email' => $email,
            'password' => 'password123',
        ])->assertOk();

        return $response->json('data.access_token');
    }

    private function asToken(string $token): self
    {
        auth('api')->forgetUser();
        auth('api')->setToken($token);

        return $this->withToken($token);
    }

    private function createBook(int $stock = 3): Book
    {
        $category = Category::create([
            'category_name' => 'Teknologi-'.uniqid(),
            'description' => 'Buku teknologi',
        ]);

        return Book::create([
            'category_id' => $category->id,
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'publisher' => 'Prentice Hall',
            'published_year' => 2008,
            'isbn' => '9780132350884-'.uniqid(),
            'stock' => $stock,
            'available_stock' => $stock,
        ]);
    }

    public function test_guest_cannot_access_dashboard_or_loans(): void
    {
        $this->getJson('/api/dashboard')->assertUnauthorized();
        $this->getJson('/api/loans')->assertUnauthorized();
        $this->postJson('/api/loans', ['book_id' => 1])->assertUnauthorized();
    }

    public function test_user_can_borrow_and_return_book_and_stock_updates(): void
    {
        [$user, $member] = $this->createUserWithMember('user1@bookspace.test', 'user', 'MBR-001');
        $book = $this->createBook(2);
        $token = $this->loginAs('user1@bookspace.test');

        // Borrow book
        $borrowRes = $this->withToken($token)->postJson('/api/loans', [
            'book_id' => $book->id,
        ]);

        $borrowRes->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'borrowed');

        $loanId = $borrowRes->json('data.id');
        $this->assertEquals(1, $book->fresh()->available_stock);

        // Return book
        $returnRes = $this->withToken($token)->postJson("/api/loans/{$loanId}/return");

        $returnRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'returned')
            ->assertJsonPath('meta.is_overdue', false);

        $this->assertEquals(2, $book->fresh()->available_stock);
        $this->assertNotNull(Loan::find($loanId)->return_date);

        // Returning again must fail
        $this->withToken($token)->postJson("/api/loans/{$loanId}/return")
            ->assertStatus(422);
    }

    public function test_borrow_fails_when_stock_is_empty(): void
    {
        $this->createUserWithMember('user1@bookspace.test', 'user', 'MBR-001');
        $book = $this->createBook(0);
        $token = $this->loginAs('user1@bookspace.test');

        $this->withToken($token)->postJson('/api/loans', [
            'book_id' => $book->id,
        ])->assertStatus(422);
    }

    public function test_user_cannot_view_or_return_another_users_loan(): void
    {
        [$user1, $member1] = $this->createUserWithMember('user1@bookspace.test', 'user', 'MBR-001');
        [$user2, $member2] = $this->createUserWithMember('user2@bookspace.test', 'user', 'MBR-002');
        $book = $this->createBook(2);

        $token1 = $this->loginAs('user1@bookspace.test');
        $token2 = $this->loginAs('user2@bookspace.test');

        $loanId = $this->asToken($token1)->postJson('/api/loans', [
            'book_id' => $book->id,
        ])->assertCreated()->json('data.id');

        $this->asToken($token2)->getJson("/api/loans/{$loanId}")->assertForbidden();
        $this->asToken($token2)->postJson("/api/loans/{$loanId}/return")->assertForbidden();
    }

    public function test_overdue_return_reports_overdue_days(): void
    {
        [$user, $member] = $this->createUserWithMember('user1@bookspace.test', 'user', 'MBR-001');
        $book = $this->createBook(2);
        $token = $this->loginAs('user1@bookspace.test');

        $loan = Loan::create([
            'member_id' => $member->id,
            'book_id' => $book->id,
            'user_id' => $user->id,
            'loan_date' => Carbon::today()->subDays(10),
            'due_date' => Carbon::today()->subDays(3),
            'return_date' => null,
            'status' => 'borrowed',
        ]);
        $book->decrement('available_stock');

        $res = $this->withToken($token)->postJson("/api/loans/{$loan->id}/return");

        $res->assertOk()
            ->assertJsonPath('meta.is_overdue', true)
            ->assertJsonPath('meta.overdue_days', 3);
    }

    public function test_admin_and_user_dashboards_return_role_appropriate_stats(): void
    {
        [$admin] = $this->createUserWithMember('admin@bookspace.test', 'admin', 'MBR-ADM');
        [$user, $member] = $this->createUserWithMember('user1@bookspace.test', 'user', 'MBR-001');
        $book = $this->createBook(3);

        $userToken = $this->loginAs('user1@bookspace.test');
        $this->asToken($userToken)->postJson('/api/loans', ['book_id' => $book->id])->assertCreated();

        $this->asToken($userToken)->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('data.role', 'user')
            ->assertJsonPath('data.stats.my_total_loans', 1)
            ->assertJsonPath('data.stats.my_active_loans', 1);

        $adminToken = $this->loginAs('admin@bookspace.test');
        $this->asToken($adminToken)->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('data.role', 'admin')
            ->assertJsonPath('data.stats.total_books', 1)
            ->assertJsonPath('data.stats.total_members', 2)
            ->assertJsonPath('data.stats.total_loans', 1)
            ->assertJsonPath('data.stats.active_loans', 1);
    }
}
