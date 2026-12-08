<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Member\StoreMemberRequest;
use App\Http\Requests\Member\UpdateMemberRequest;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class MemberController extends Controller
{
    use ApiResponse;

    /**
     * List library members with optional search and pagination (Admin only).
     */
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('manage-members');

        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $members = Member::query()
            ->with('user:id,name,username,email,role')
            ->withCount('loans')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('member_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['active', 'inactive'], true), fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate($this->resolvePerPage($request));

        return $this->paginatedResponse($members, MemberResource::class, 'Daftar anggota berhasil diambil.');
    }

    /**
     * Create a new library member (Admin only).
     */
    public function store(StoreMemberRequest $request): JsonResponse
    {
        Gate::authorize('manage-members');

        $data = $request->validated();

        $member = DB::transaction(function () use ($data): Member {
            if (empty($data['member_code'])) {
                $data['member_code'] = $this->generateMemberCode();
            }
            $data['status'] = $data['status'] ?? 'active';

            return Member::create($data);
        });

        $member->load('user:id,name,username,email,role');
        $member->loadCount('loans');

        return $this->successResponse(
            (new MemberResource($member))->resolve(),
            'Anggota berhasil ditambahkan.',
            Response::HTTP_CREATED
        );
    }

    /**
     * Show a single library member (Admin only).
     */
    public function show(Member $member): JsonResponse
    {
        Gate::authorize('manage-members');

        $member->load('user:id,name,username,email,role');
        $member->loadCount('loans');

        return $this->successResponse(
            (new MemberResource($member))->resolve(),
            'Detail anggota berhasil diambil.'
        );
    }

    /**
     * Update an existing library member (Admin only).
     */
    public function update(UpdateMemberRequest $request, Member $member): JsonResponse
    {
        Gate::authorize('manage-members');

        $member->update($request->validated());
        $member->load('user:id,name,username,email,role');
        $member->loadCount('loans');

        return $this->successResponse(
            (new MemberResource($member))->resolve(),
            'Data anggota berhasil diperbarui.'
        );
    }

    /**
     * Activate or deactivate a library member (Admin only).
     */
    public function updateStatus(Request $request, Member $member): JsonResponse
    {
        Gate::authorize('manage-members');

        $validated = $request->validate([
            'status' => ['required', 'in:active,inactive'],
        ], [
            'status.required' => 'Status anggota wajib diisi.',
            'status.in' => 'Status anggota harus bernilai active atau inactive.',
        ]);

        $member->update(['status' => $validated['status']]);
        $member->load('user:id,name,username,email,role');
        $member->loadCount('loans');

        $message = $validated['status'] === 'inactive'
            ? 'Anggota berhasil dinonaktifkan.'
            : 'Anggota berhasil diaktifkan kembali.';

        return $this->successResponse(
            (new MemberResource($member))->resolve(),
            $message
        );
    }

    /**
     * Delete a library member when they have no loan history (Admin only).
     */
    public function destroy(Member $member): JsonResponse
    {
        Gate::authorize('manage-members');

        if ($member->loans()->exists()) {
            return $this->errorResponse(
                'Anggota tidak dapat dihapus karena masih memiliki riwayat peminjaman. Gunakan fitur nonaktifkan anggota jika diperlukan.',
                Response::HTTP_CONFLICT
            );
        }

        $member->delete();

        return $this->successResponse(null, 'Anggota berhasil dihapus.');
    }

    private function generateMemberCode(): string
    {
        $prefix = 'MBR-' . date('y');
        $sequence = (int) (Member::max('id') ?? 0) + 1;

        do {
            $code = $prefix . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while (Member::where('member_code', $code)->exists());

        return $code;
    }
}
