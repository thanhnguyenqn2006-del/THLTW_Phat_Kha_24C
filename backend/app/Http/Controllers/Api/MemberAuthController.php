<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\MemberResource;
use App\Mail\ChangePasswordOtpMail;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class MemberAuthController extends Controller
{
    /**
     * POST /api/auth/register - Đăng ký thành viên.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $member = Member::create($request->validated());
        $token = $member->createToken('member-token')->plainTextToken;

        return response()->json([
            'message' => 'Đăng ký thành công.',
            'token' => $token,
            'token_type' => 'Bearer',
            'member' => new MemberResource($member->refresh()),
        ], 201);
    }

    /**
     * POST /api/auth/login - Đăng nhập thành viên.
     */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $member = Member::where('email', $data['email'])->first();

        if (! $member || ! Hash::check($data['password'], $member->password)) {
            return response()->json(['message' => 'Email hoặc mật khẩu không đúng.'], 401);
        }

        if ((int) $member->status !== 1) {
            return response()->json(['message' => 'Tài khoản đã bị khóa.'], 403);
        }

        $token = $member->createToken('member-token')->plainTextToken;

        return response()->json([
            'message' => 'Đăng nhập thành công.',
            'token' => $token,
            'token_type' => 'Bearer',
            'member' => new MemberResource($member),
        ]);
    }

    /**
     * POST /api/auth/logout - Đăng xuất (xóa token đang dùng).
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Đã đăng xuất.']);
    }

    /**
     * GET /api/auth/me - Thông tin thành viên đang đăng nhập.
     */
    public function me(Request $request): MemberResource
    {
        return new MemberResource($request->user());
    }

    /**
     * PUT /api/auth/profile (hoặc /api/auth/me) - Cập nhật thông tin thành viên.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        /** @var Member $member */
        $member = $request->user();

        $data = $request->validate([
            'full_name' => ['sometimes', 'required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'string', 'max:255'],
        ], [
            'full_name.required' => 'Vui lòng nhập họ tên.',
            'full_name.max' => 'Họ tên tối đa 150 ký tự.',
        ]);

        $member->update($data);

        return response()->json([
            'message' => 'Cập nhật thông tin thành công.',
            'member' => new MemberResource($member->fresh()),
        ]);
    }

    /**
     * POST /api/auth/password/otp - Kiểm tra mật khẩu hiện tại, sinh và gửi OTP qua email.
     */
    public function sendPasswordOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
        ]);

        /** @var Member $member */
        $member = $request->user();

        if (! Hash::check($data['current_password'], $member->password)) {
            return response()->json([
                'message' => 'Mật khẩu hiện tại không đúng.',
                'errors' => [
                    'current_password' => ['Mật khẩu hiện tại không đúng.'],
                ],
            ], 422);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresInMinutes = 10;

        $member->forceFill([
            'reset_token' => Hash::make($otp),
            'reset_expires' => now()->addMinutes($expiresInMinutes),
        ])->save();

        Mail::to($member->email)->send(new ChangePasswordOtpMail($member, $otp, $expiresInMinutes));

        return response()->json([
            'message' => 'Đã gửi mã OTP về email của bạn.',
            'expires_in_minutes' => $expiresInMinutes,
        ]);
    }

    /**
     * PUT /api/auth/password - Xác nhận OTP và đặt mật khẩu mới.
     */
    public function changePasswordWithOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'otp' => ['required', 'string', 'size:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'otp.required' => 'Vui lòng nhập mã OTP.',
            'otp.size' => 'Mã OTP phải gồm 6 ký tự.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới tối thiểu 6 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        /** @var Member $member */
        $member = $request->user();

        $isValidOtp = $member->reset_token !== null
            && $member->reset_expires !== null
            && $member->reset_expires->isFuture()
            && Hash::check($data['otp'], $member->reset_token);

        if (! $isValidOtp) {
            return response()->json([
                'message' => 'Mã OTP không hợp lệ hoặc đã hết hạn.',
                'errors' => [
                    'otp' => ['Mã OTP không hợp lệ hoặc đã hết hạn.'],
                ],
            ], 422);
        }

        $member->forceFill([
            'password' => $data['password'],
            'reset_token' => null,
            'reset_expires' => null,
        ])->save();

        return response()->json(['message' => 'Đổi mật khẩu thành công.']);
    }
}
