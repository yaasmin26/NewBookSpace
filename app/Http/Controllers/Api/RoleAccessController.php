<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class RoleAccessController extends Controller
{
    /**
     * Verify administrator authorization for library management capabilities.
     */
    public function adminAccess(): JsonResponse
    {
        Gate::authorize('access-admin');

        return response()->json([
            'success' => true,
            'message' => 'Akses administrator terverifikasi.',
            'data' => [
                'role' => auth('api')->user()->role,
                'permissions' => [
                    'manage_books' => Gate::allows('manage-books'),
                    'manage_categories' => Gate::allows('manage-categories'),
                    'manage_members' => Gate::allows('manage-members'),
                    'manage_loans' => Gate::allows('manage-loans'),
                ],
            ],
        ]);
    }

    /**
     * Verify standard user authorization for member portal capabilities.
     */
    public function userAccess(): JsonResponse
    {
        Gate::authorize('access-user');

        return response()->json([
            'success' => true,
            'message' => 'Akses user terverifikasi.',
            'data' => [
                'role' => auth('api')->user()->role,
                'permissions' => [
                    'access_user' => Gate::allows('access-user'),
                    'manage_books' => Gate::allows('manage-books'),
                ],
            ],
        ]);
    }
}
