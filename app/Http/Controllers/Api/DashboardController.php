<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        }

        return $this->userDashboard($user->id);
    }

    public function adminDashboard(): JsonResponse
    {
        $today = Carbon::today();

        return response()->json([
            'success' => true,
            'data' => [
                'role' => 'admin',
                'stats' => [
                    'total_books' => Book::count(),
                    'total_categories' => Category::count(),
                    'total_members' => Member::count(),
                    'total_loans' => Loan::count(),
                    'active_loans' => Loan::where('status', 'borrowed')->count(),
                    'returned_loans' => Loan::where('status', 'returned')->count(),
                    'overdue_loans' => Loan::where('status', 'borrowed')
                        ->whereDate('due_date', '<', $today)
                        ->count(),
                ],
                'recent_loans' => Loan::with(['book:id,title,author,cover_image', 'member:id,member_code,name'])
                    ->latest()
                    ->take(5)
                    ->get(),
            ],
        ]);
    }

    public function userDashboard(int $userId): JsonResponse
    {
        $today = Carbon::today();
        $member = Member::where('user_id', $userId)->first();

        if (! $member) {
            return response()->json([
                'success' => true,
                'data' => [
                    'role' => 'user',
                    'stats' => [
                        'total_books' => Book::count(),
                        'total_categories' => Category::count(),
                        'my_total_loans' => 0,
                        'my_active_loans' => 0,
                        'my_returned_loans' => 0,
                        'my_overdue_loans' => 0,
                    ],
                    'recent_loans' => [],
                ],
            ]);
        }

        $baseQuery = Loan::where('member_id', $member->id);

        return response()->json([
            'success' => true,
            'data' => [
                'role' => 'user',
                'stats' => [
                    'total_books' => Book::count(),
                    'total_categories' => Category::count(),
                    'my_total_loans' => (clone $baseQuery)->count(),
                    'my_active_loans' => (clone $baseQuery)->where('status', 'borrowed')->count(),
                    'my_returned_loans' => (clone $baseQuery)->where('status', 'returned')->count(),
                    'my_overdue_loans' => (clone $baseQuery)->where('status', 'borrowed')
                        ->whereDate('due_date', '<', $today)
                        ->count(),
                ],
                'recent_loans' => (clone $baseQuery)
                    ->with(['book:id,title,author,cover_image', 'member:id,member_code,name'])
                    ->latest()
                    ->take(5)
                    ->get(),
            ],
        ]);
    }
}
