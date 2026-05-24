<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP</title>
    <style>
        body { margin: 0; padding: 0; background: #f1f5f9; font-family: 'Inter', Arial, sans-serif; }
        .wrapper { max-width: 520px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: #6366f1; padding: 32px 40px; text-align: center; }
        .header-icon { width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px; }
        .header h1 { color: #ffffff; font-size: 20px; font-weight: 700; margin: 0; }
        .header p { color: rgba(255,255,255,0.8); font-size: 13px; margin: 4px 0 0; }
        .body { padding: 36px 40px; }
        .greeting { font-size: 16px; color: #1e293b; font-weight: 600; margin-bottom: 8px; }
        .text { font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 24px; }
        .otp-box { background: #f8fafc; border: 2px dashed #6366f1; border-radius: 12px; padding: 24px; text-align: center; margin-bottom: 24px; }
        .otp-label { font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .otp-code { font-size: 42px; font-weight: 800; color: #6366f1; letter-spacing: 10px; font-family: 'Courier New', monospace; }
        .expiry { font-size: 12px; color: #94a3b8; margin-top: 8px; }
        .warning { background: #fef9c3; border: 1px solid #fde047; border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #854d0e; margin-bottom: 24px; }
        .footer { background: #f8fafc; padding: 20px 40px; text-align: center; border-top: 1px solid #e2e8f0; }
        .footer p { font-size: 12px; color: #94a3b8; margin: 0; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div class="header-icon">
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z" fill="white"/>
                </svg>
            </div>
            <h1>{{ config('app.name') }}</h1>
            <p>Password Reset Request</p>
        </div>

        <div class="body">
            <p class="greeting">Hello, {{ $userName }} 👋</p>
            <p class="text">
                We received a request to reset the password for your account.
                Use the OTP below to proceed. This code is valid for <strong>10 minutes</strong>.
            </p>

            <div class="otp-box">
                <div class="otp-label">Your One-Time Password</div>
                <div class="otp-code">{{ $otp }}</div>
                <div class="expiry">⏱ Expires in 10 minutes</div>
            </div>

            <div class="warning">
                🔒 If you did not request a password reset, please ignore this email.
                Your password will remain unchanged.
            </div>

            <p class="text" style="margin-bottom:0;">
                For security, never share this OTP with anyone — including our support team.
            </p>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} {{ config('app.name') }} · This is an automated message, please do not reply.</p>
        </div>
    </div>
</body>
</html>
