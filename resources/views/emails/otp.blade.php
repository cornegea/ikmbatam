<!DOCTYPE html>
<html>
<head>
    <title>Kode OTP SIMBA IKM</title>
</head>
<body style="font-family: Arial, sans-serif; text-align: center; padding: 20px; background-color: #f8f9fa;">
    <div style="max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <h2 style="color: #198754;">Selamat Datang di SIMBA IKM Batam</h2>
        <p style="color: #555;">Berikut adalah kode verifikasi 6-digit Anda. Jangan berikan kode ini kepada siapa pun.</p>
        
        <h1 style="background: #e9ecef; padding: 15px; letter-spacing: 10px; color: #333; border-radius: 8px;">
            {{ $otpCode }}
        </h1>
        
        <p style="color: #888; font-size: 12px; margin-top: 20px;">Kode ini hanya berlaku selama 10 menit.</p>
    </div>
</body>
</html>