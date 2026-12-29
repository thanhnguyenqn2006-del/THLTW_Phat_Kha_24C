<?php

namespace Tests\Feature;

use App\Mail\ChangePasswordOtpMail;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthAndProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_register_login_me_logout_and_locked_check(): void
    {
        // Register
        $reg = $this->postJson('/api/auth/register', [
            'full_name' => 'Nguyễn Văn An',
            'email' => 'an.nguyen@example.com',
            'password' => '123456',
            'password_confirmation' => '123456',
        ]);

        $reg->assertStatus(201)
            ->assertJsonStructure(['message', 'token', 'token_type', 'member' => ['id', 'full_name', 'email', 'status']])
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('member.status', 1);

        // Duplicate email -> 422
        $this->postJson('/api/auth/register', [
            'full_name' => 'An 2',
            'email' => 'an.nguyen@example.com',
            'password' => '123456',
            'password_confirmation' => '123456',
        ])->assertStatus(422);

        // Wrong password -> 401
        $this->postJson('/api/auth/login', [
            'email' => 'an.nguyen@example.com',
            'password' => 'wrongpass',
        ])->assertStatus(401);

        // Login -> 200 + token
        $login = $this->postJson('/api/auth/login', [
            'email' => 'an.nguyen@example.com',
            'password' => '123456',
        ])->assertStatus(200);

        $memberToken = $login->json('token');

        // /me with token -> 200; without token -> 401
        $this->getJson('/api/auth/me')->assertStatus(401);
        $this->withToken($memberToken)
            ->getJson('/api/auth/me')
            ->assertStatus(200)
            ->assertJsonPath('data.email', 'an.nguyen@example.com');

        // Member updates own profile (PUT /api/auth/me & /api/auth/profile)
        $this->withToken($memberToken)
            ->putJson('/api/auth/me', [
                'full_name' => 'Nguyễn Văn An Updated',
                'phone' => '0909888777',
                'address' => 'Quận 1, TP.HCM',
            ])
            ->assertStatus(200)
            ->assertJsonPath('member.full_name', 'Nguyễn Văn An Updated')
            ->assertJsonPath('member.phone', '0909888777');

        // Lock member -> existing token gets 403
        Member::where('email', 'an.nguyen@example.com')->update(['status' => 0]);
        app('auth')->forgetGuards();
        $this->withToken($memberToken)->getJson('/api/auth/me')->assertStatus(403);

        // Unlock, logout -> old token returns 401
        Member::where('email', 'an.nguyen@example.com')->update(['status' => 1]);
        app('auth')->forgetGuards();
        $this->withToken($memberToken)->postJson('/api/auth/logout')->assertStatus(200);
        app('auth')->forgetGuards();
        $this->withToken($memberToken)->getJson('/api/auth/me')->assertStatus(401);
    }

    public function test_admin_auth_role_authorization_and_crud_protection(): void
    {
        Category::create(['name' => 'Phong khach', 'slug' => 'phong-khach', 'is_active' => true]);

        $admin = Admin::create([
            'username' => 'admin',
            'password' => '123456',
            'full_name' => 'Quản trị viên',
            'email' => 'admin@thltw.local',
            'role' => 'admin',
            'status' => 1,
        ]);

        $member = Member::create([
            'full_name' => 'Member User',
            'email' => 'member@example.com',
            'password' => '123456',
            'status' => 1,
        ]);

        $memberToken = $member->createToken('member-token')->plainTextToken;

        // Public GET categories still works without token
        $this->getJson('/api/categories')->assertStatus(200);

        // Admin CRUD without token -> 401
        $this->getJson('/api/admin/categories')->assertStatus(401);
        $this->postJson('/api/admin/categories', ['name' => 'Test'])->assertStatus(401);

        // Admin CRUD or /admin/me with member token -> 403
        $this->withToken($memberToken)->getJson('/api/admin/me')->assertStatus(403);
        $this->withToken($memberToken)->getJson('/api/admin/categories')->assertStatus(403);
        $this->withToken($memberToken)->postJson('/api/admin/categories', ['name' => 'Test'])->assertStatus(403);

        // Admin login -> 200 + updates last_login
        $login = $this->postJson('/api/admin/login', [
            'username' => 'admin',
            'password' => '123456',
        ])->assertStatus(200);

        $adminToken = $login->json('token');
        $this->assertNotNull($admin->fresh()->last_login);

        // Admin calling /admin/me, /admin/dashboard, and /admin/categories -> 200
        app('auth')->forgetGuards();
        $this->withToken($adminToken)->getJson('/api/admin/me')->assertStatus(200);
        $this->withToken($adminToken)->getJson('/api/admin/dashboard')->assertStatus(200)->assertJsonPath('data.categories_count', 1);
        $this->withToken($adminToken)->getJson('/api/admin/categories')->assertStatus(200);

        // Admin change password (wrong current -> 422, valid -> 200)
        $this->withToken($adminToken)->putJson('/api/admin/password', [
            'current_password' => 'wrong',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertStatus(422);

        $this->withToken($adminToken)->putJson('/api/admin/password', [
            'current_password' => '123456',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertStatus(200);
        $this->assertTrue(Hash::check('newpass123', $admin->fresh()->password));

        // Role 'admin' creates editor1 -> 201
        $this->withToken($adminToken)->postJson('/api/admin/register', [
            'username' => 'editor1',
            'full_name' => 'Biên tập 1',
            'email' => 'editor1@thltw.local',
            'password' => '123456',
            'password_confirmation' => '123456',
            'role' => 'editor',
        ])->assertStatus(201)
            ->assertJsonPath('data.role', 'editor');

        // Editor logs in -> allowed to call /admin/me, forbidden (403) to register new admin
        $editorLogin = $this->postJson('/api/admin/login', [
            'username' => 'editor1',
            'password' => '123456',
        ])->assertStatus(200);
        $editorToken = $editorLogin->json('token');

        app('auth')->forgetGuards();
        $this->withToken($editorToken)->getJson('/api/admin/me')->assertStatus(200);
        $this->withToken($editorToken)->postJson('/api/admin/register', [
            'username' => 'editor2',
            'full_name' => 'Biên tập 2',
            'password' => '123456',
            'password_confirmation' => '123456',
        ])->assertStatus(403);

        // Lock admin -> old token gets 403
        Admin::where('id', $admin->id)->update(['status' => 0]);
        app('auth')->forgetGuards();
        $this->withToken($adminToken)->getJson('/api/admin/categories')->assertStatus(403);

        // Unlock and logout -> old token returns 401
        Admin::where('id', $admin->id)->update(['status' => 1]);
        app('auth')->forgetGuards();
        $this->withToken($adminToken)->postJson('/api/admin/logout')->assertStatus(200);
        app('auth')->forgetGuards();
        $this->withToken($adminToken)->getJson('/api/admin/categories')->assertStatus(401);
    }

    public function test_member_change_password_via_email_otp(): void
    {
        Mail::fake();

        $member = Member::create([
            'full_name' => 'OTP User',
            'email' => 'otp.user@example.com',
            'password' => '123456',
            'status' => 1,
        ]);

        $token = $member->createToken('member-token')->plainTextToken;

        // Wrong current password -> 422
        $this->withToken($token)->postJson('/api/auth/password/otp', [
            'current_password' => 'wrongpass',
        ])->assertStatus(422);

        Mail::assertNothingSent();

        // Correct current password -> sends ChangePasswordOtpMail with 6-digit OTP
        $this->withToken($token)->postJson('/api/auth/password/otp', [
            'current_password' => '123456',
        ])->assertStatus(200);

        $capturedOtp = null;
        Mail::assertSent(ChangePasswordOtpMail::class, function (ChangePasswordOtpMail $mail) use ($member, &$capturedOtp) {
            $capturedOtp = $mail->otp;
            return $mail->hasTo($member->email) && strlen($mail->otp) === 6;
        });

        // Wrong OTP -> 422
        $this->withToken($token)->putJson('/api/auth/password', [
            'otp' => '999999',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertStatus(422);

        // Correct OTP -> 200 and password updated
        $this->withToken($token)->putJson('/api/auth/password', [
            'otp' => $capturedOtp,
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertStatus(200);

        $freshMember = $member->fresh();
        $this->assertTrue(Hash::check('newpass123', $freshMember->password));
        $this->assertNull($freshMember->reset_token);
        $this->assertNull($freshMember->reset_expires);
    }
}
