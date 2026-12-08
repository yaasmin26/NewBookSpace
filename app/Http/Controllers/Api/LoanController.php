<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoanRequest;
use App\Models\Loan;
use App\Models\Member;
use App\Services\LoanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function __construct(private LoanService $loanService) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Loan::with(['book:id,title,author,cover_image', 'member:id,member_code,name'])
            ->latest();

        if ($user->role !== 'admin') {
            $member = Member::where('user_id', $user->id)->first();
            if (! $member) {
                return response()->json(['success' => true, 'data' => []]);
            }
            $query->where('member_id', $member->id);
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }

    public function store(StoreLoanRequest $request): JsonResponse
    {
        $loan = $this->loanService->borrow($request->user(), $request->integer('book_id'));

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil.',
            'data' => $loan,
        ], 201);
    }

    public function show(Request $request, Loan $loan): JsonResponse
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            $member = Member::where('user_id', $user->id)->first();
            if (! $member || $loan->member_id !== $member->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden.',
                ], 403);
            }
        }

        return response()->json([
            'success' => true,
            'data' => $loan->load(['book:id,title,author,cover_image', 'member:id,member_code,name']),
        ]);
    }

    public function returnBook(Request $request, Loan $loan): JsonResponse
    {
        $result = $this->loanService->returnBook($loan, $request->user());

        $message = $result['is_overdue']
            ? "Pengembalian berhasil. Terlambat {$result['overdue_days']} hari."
            : 'Pengembalian berhasil.';

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $result['loan'],
            'meta' => [
                'is_overdue' => $result['is_overdue'],
                'overdue_days' => $result['overdue_days'],
            ],
        ]);
    }
}