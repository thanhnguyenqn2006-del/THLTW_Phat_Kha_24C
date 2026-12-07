<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends ApiController
{
    /**
     * Register a new member account (FUNC-MEM-01).
     */
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => 'member',
            'is_active' => true,
            'password' => $data['password'],
        ]);

        $token = $user->createToken('member-token')->plainTextToken;

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
        ], 'Đăng ký tài khoản thành công', 201);
    }

    /**
     * Member login (FUNC-MEM-02).
     */
    public function login(Request $request): JsonResponse
    {
        return $this->attemptLogin($request, false);
    }

    /**
     * Admin back-office login (FUNC-ADM-AUTH-01).
     */
    public function adminLogin(Request $request): JsonResponse
    {
        return $this->attemptLogin($request, true);
    }

    /**
     * Logout current user/admin by revoking active Sanctum token (FUNC-MEM-03 / FUNC-ADM-AUTH-02).
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return $this->successResponse(null, 'Đăng xuất thành công');
    }

    /**
     * Request a password reset token (FUNC-MEM-04).
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $plainToken = Str::random(6);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $data['email']],
            [
                'token' => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        $payload = ['email' => $data['email']];
        if (config('app.debug')) {
            $payload['reset_token'] = $plainToken;
        }

        return $this->successResponse(
            $payload,
            'Đã tạo mã khôi phục mật khẩu. Vui lòng kiểm tra email và nhập mã xác nhận.'
        );
    }

    /**
     * Reset user password with reset token (FUNC-MEM-04).
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'token' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        if (!$record || !Hash::check($data['token'], $record->token)) {
            return $this->errorResponse('Mã khôi phục mật khẩu không hợp lệ.', 422);
        }

        if ($record->created_at && Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            return $this->errorResponse('Mã khôi phục mật khẩu đã hết hạn.', 422);
        }

        $user = User::where('email', $data['email'])->firstOrFail();
        $user->update(['password' => $data['password']]);
        $user->tokens()->delete();

        DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

        return $this->successResponse(null, 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập lại.');
    }

    /**
     * Get authenticated member/admin profile (FUNC-MEM-05).
     */
    public function profile(Request $request): JsonResponse
    {
        return $this->successResponse($request->user(), 'Lấy thông tin tài khoản thành công');
    }

    /**
     * Update authenticated member profile (FUNC-MEM-05).
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update($data);

        return $this->successResponse($user->fresh(), 'Cập nhật thông tin cá nhân thành công');
    }

    /**
     * Change password for authenticated member (FUNC-MEM-05).
     */
    public function changePassword(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return $this->errorResponse('Mật khẩu hiện tại không chính xác.', 422);
        }

        $user->update(['password' => $data['password']]);

        return $this->successResponse(null, 'Đổi mật khẩu thành công');
    }

    /**
     * Shared credential verification for member and admin login.
     */
    private function attemptLogin(Request $request, bool $requireAdmin): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return $this->errorResponse('Email hoặc mật khẩu không chính xác.', 401);
        }

        if (!$user->is_active) {
            return $this->errorResponse('Tài khoản của bạn đã bị khóa.', 403);
        }

        if ($requireAdmin && $user->role !== 'admin') {
            return $this->errorResponse('Tài khoản không có quyền truy cập quản trị.', 403);
        }

        $tokenName = $requireAdmin ? 'admin-token' : 'member-token';
        $token = $user->createToken($tokenName)->plainTextToken;

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
        ], 'Đăng nhập thành công');
    }
}
