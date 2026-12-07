<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MemberController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query()
            ->where('role', 'member')
            ->withCount('orders')
            ->orderByDesc('id');

        $this->applyKeyword($query, $request, ['name', 'email', 'phone']);

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 12)));
    }

    public function show(int $id): JsonResponse
    {
        $member = User::where('role', 'member')
            ->with(['orders' => fn ($q) => $q->latest('id')->withCount('items')])
            ->find($id);

        if (!$member) {
            return $this->errorResponse('Không tìm thấy thành viên.', 404);
        }

        return $this->successResponse($member);
    }

    public function toggleStatus(Request $request, int $id): JsonResponse
    {
        $member = User::where('role', 'member')->find($id);
        if (!$member) {
            return $this->errorResponse('Không tìm thấy thành viên.', 404);
        }

        $nextActive = $request->has('is_active')
            ? $request->boolean('is_active')
            : !$member->is_active;

        $member->update(['is_active' => $nextActive]);

        if (!$nextActive) {
            $member->tokens()->delete();
        }

        $msg = $nextActive ? 'Đã mở khóa tài khoản thành viên' : 'Đã khóa tài khoản thành viên';

        return $this->successResponse($member->fresh(), $msg);
    }

    public function destroy(int $id): JsonResponse
    {
        $member = User::where('role', 'member')->withCount('orders')->find($id);
        if (!$member) {
            return $this->errorResponse('Không tìm thấy thành viên.', 404);
        }

        if ($member->orders_count > 0) {
            return $this->errorResponse("Không thể xóa thành viên đã có {$member->orders_count} đơn hàng (hãy khóa tài khoản thay vì xóa).", 422);
        }

        $member->tokens()->delete();
        $member->delete();

        return $this->successResponse(null, 'Xóa thành viên thành công');
    }
}
