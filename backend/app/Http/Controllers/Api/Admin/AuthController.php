<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRegisterRequest;
use App\Http\Resources\AdminResource;
use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * POST /api/admin/login - Đăng nhập quản trị viên.
     */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $admin = Admin::where('username', $data['username'])->first();

        if (! $admin || ! Hash::check($data['password'], $admin->password)) {
            return response()->json(['message' => 'Tên đăng nhập hoặc mật khẩu không đúng.'], 401);
        }

        if ((int) $admin->status !== 1) {
            return response()->json(['message' => 'Tài khoản quản trị đã bị vô hiệu hóa.'], 403);
        }

        $admin->update(['last_login' => now()]);

        return response()->json([
            'message' => 'Đăng nhập thành công.',
            'token' => $admin->createToken('admin-token')->plainTextToken,
            'token_type' => 'Bearer',
            'admin' => new AdminResource($admin),
        ]);
    }

    /**
     * POST /api/admin/logout - Đăng xuất quản trị viên.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Đã đăng xuất.']);
    }

    /**
     * GET /api/admin/me - Thông tin quản trị viên đang đăng nhập.
     */
    public function me(Request $request): AdminResource
    {
        return new AdminResource($request->user());
    }

    /**
     * PUT /api/admin/password - Quản trị viên đổi mật khẩu.
     */
    public function changePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới tối thiểu 6 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        /** @var Admin $admin */
        $admin = $request->user();

        if (! Hash::check($data['current_password'], $admin->password)) {
            return response()->json([
                'message' => 'Mật khẩu hiện tại không đúng.',
                'errors' => [
                    'current_password' => ['Mật khẩu hiện tại không đúng.'],
                ],
            ], 422);
        }

        $admin->update(['password' => $data['password']]);

        return response()->json(['message' => 'Đổi mật khẩu quản trị thành công.']);
    }

    /**
     * POST /api/admin/register - Admin đang đăng nhập tạo tài khoản quản trị mới.
     */
    public function register(AdminRegisterRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['role'] = $data['role'] ?? 'admin';

        $admin = Admin::create($data);

        return (new AdminResource($admin->refresh()))
            ->additional(['message' => 'Tạo tài khoản quản trị thành công.'])
            ->response()
            ->setStatusCode(201);
    }
}
