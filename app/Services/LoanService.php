<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanService
{
    public const LOAN_DAYS = 7;
    public const MAX_ACTIVE_LOANS = 3;

    public function borrow(User $user, int $bookId): Loan
    {
        $member = Member::where('user_id', $user->id)->first();

        if (! $member) {
            throw ValidationException::withMessages([
                'member' => ['Akun Anda belum terdaftar sebagai anggota perpustakaan.'],
            ]);
        }

        if ($member->status !== 'active') {
            throw ValidationException::withMessages([
                'member' => ['Status keanggotaan Anda tidak aktif.'],
            ]);
        }

        return DB::transaction(function () use ($member, $user, $bookId) {
            $book = Book::lockForUpdate()->findOrFail($bookId);

            $activeLoans = Loan::where('member_id', $member->id)
                ->where('status', 'borrowed')
                ->count();

            if ($activeLoans >= self::MAX_ACTIVE_LOANS) {
                throw ValidationException::withMessages([
                    'loan' => ['Batas maksimal peminjaman ('.self::MAX_ACTIVE_LOANS.' buku) sudah tercapai.'],
                ]);
            }

            $alreadyBorrowed = Loan::where('member_id', $member->id)
                ->where('book_id', $book->id)
                ->where('status', 'borrowed')
                ->exists();

            if ($alreadyBorrowed) {
                throw ValidationException::withMessages([
                    'book_id' => ['Anda sedang meminjam buku ini.'],
                ]);
            }

            if ($book->available_stock < 1) {
                throw ValidationException::withMessages([
                    'book_id' => ['Stok buku tidak tersedia.'],
                ]);
            }

            $today = Carbon::today();

            $loan = Loan::create([
                'member_id' => $member->id,
                'book_id' => $book->id,
                'user_id' => $user->id,
                'loan_date' => $today,
                'due_date' => $today->copy()->addDays(self::LOAN_DAYS),
                'return_date' => null,
                'status' => 'borrowed',
            ]);

            $book->decrement('available_stock');

            return $loan->load('book:id,title,author,cover_image');
        });
    }

    /**
     * Return a borrowed book, restore stock, and calculate overdue days if late.
     *
     * @return array{loan: Loan, is_overdue: bool, overdue_days: int}
     */
    public function returnBook(Loan $loan, User $user): array
    {
        if ($user->role !== 'admin') {
            $member = Member::where('user_id', $user->id)->first();
            if (! $member || $loan->member_id !== $member->id) {
                throw new \Illuminate\Auth\Access\AuthorizationException('Anda tidak memiliki izin untuk mengembalikan peminjaman ini.');
            }
        }

        if ($loan->status !== 'borrowed' || $loan->return_date !== null) {
            throw ValidationException::withMessages([
                'loan' => ['Buku ini sudah dikembalikan atau tidak sedang dipinjam.'],
            ]);
        }

        return DB::transaction(function () use ($loan) {
            $book = Book::lockForUpdate()->findOrFail($loan->book_id);
            $today = Carbon::today();

            $isOverdue = $today->gt($loan->due_date);
            $overdueDays = $isOverdue ? (int) $loan->due_date->diffInDays($today) : 0;

            $loan->update([
                'return_date' => $today,
                'status' => 'returned',
            ]);

            $book->increment('available_stock');

            return [
                'loan' => $loan->fresh(['book:id,title,author,cover_image', 'member:id,member_code,name']),
                'is_overdue' => $isOverdue,
                'overdue_days' => $overdueDays,
            ];
        });
    }
}