<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Mã OTP đổi mật khẩu</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #222;">
    <h2>Xin chào {{ $member->full_name }},</h2>
    <p>Bạn vừa yêu cầu đổi mật khẩu tài khoản thành viên.</p>
    <p>Mã OTP xác thực của bạn là:</p>
    <p style="font-size: 24px; font-weight: bold; letter-spacing: 4px; color: #1d4ed8;">{{ $otp }}</p>
    <p>Mã có hiệu lực trong vòng <strong>{{ $expiresInMinutes }} phút</strong>. Vui lòng không chia sẻ mã này với bất kỳ ai.</p>
</body>
</html>
