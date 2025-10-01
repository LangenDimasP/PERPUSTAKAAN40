@component('mail::message')
{{-- Custom CSS untuk styling orange --}}
<style>
    .header-section {
        background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
        padding: 30px 20px;
        text-align: center;
        border-radius: 12px 12px 0 0;
        margin: -20px -20px 20px -20px;
    }
    .header-title {
        color: white;
        font-size: 28px;
        font-weight: bold;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .success-badge {
        background: #ff6b35;
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: bold;
        display: inline-block;
        margin: 10px 0;
        font-size: 14px;
    }
    .info-box {
        background: #fff5f0;
        border-left: 4px solid #ff6b35;
        padding: 20px;
        margin: 20px 0;
        border-radius: 0 8px 8px 0;
    }
    .credentials-list {
        background: #fafafa;
        border: 2px solid #ffe4d6;
        border-radius: 8px;
        padding: 15px;
        margin: 15px 0;
    }
    .credentials-list li {
        color: #333;
        margin: 8px 0;
        font-weight: 500;
    }
    .highlight-text {
        color: #ff6b35;
        font-weight: bold;
    }
    .footer-section {
        background: #f8f9fa;
        border-top: 3px solid #ff6b35;
        padding: 20px;
        margin: 30px -20px -20px -20px;
        text-align: center;
        border-radius: 0 0 12px 12px;
    }
    .school-name {
        color: #ff6b35;
        font-weight: bold;
        font-size: 16px;
    }
    .divider {
        height: 2px;
        background: linear-gradient(to right, transparent, #ff6b35, transparent);
        margin: 20px 0;
    }
</style>

<div class="header-section">
    <h1 class="header-title">🎉 Akun Disetujui!</h1>
    <div class="success-badge">APPROVED</div>
</div>

Yth. **{{ $user->name }}**,

<div class="divider"></div>

<div class="info-box">
    <p style="margin: 0; font-size: 18px;"><strong>Selamat! Akun perpustakaan Anda telah <span class="highlight-text">berhasil disetujui</span>.</strong></p>
</div>

Anda sekarang dapat mengakses sistem **Perpustakaan SMKN 40 Jakarta** dengan informasi login berikut:

<div class="credentials-list">
    <ul style="list-style: none; padding: 0;">
        <li>📧 <strong>Email:</strong> {{ $user->email }}</li>
        <li>🔐 <strong>Password:</strong> (Password yang Anda daftarkan)</li>
    </ul>
</div>

@component('mail::button', ['url' => route('login'), 'color' => 'success'])
🚀 Login Sekarang
@endcomponent

<div class="divider"></div>

**📋 Catatan Penting:**

<div style="background: #fff8f5; border-radius: 8px; padding: 15px; border: 1px solid #ffe4d6;">
    <ul style="color: #666; margin: 0;">
        <li>✅ Email ini adalah pemberitahuan resmi dari <span class="highlight-text">Perpustakaan SMKN 40 Jakarta</span></li>
        <li>🆘 Jika Anda mengalami kesulitan login, silakan hubungi petugas perpustakaan</li>
        <li>💾 Harap simpan email ini sebagai referensi untuk akses mendatang</li>
    </ul>
</div>

<div class="footer-section">
    <p style="margin: 0; color: #666;">Hormat kami,</p>
    <p class="school-name">📚 Tim Perpustakaan SMKN 40 Jakarta</p>
    <p style="margin: 10px 0 0 0; color: #888; font-size: 14px;">
        🌐 Website: <a href="{{ config('app.url') }}" style="color: #ff6b35; text-decoration: none;">{{ config('app.url') }}</a>
    </p>
</div>

@endcomponent