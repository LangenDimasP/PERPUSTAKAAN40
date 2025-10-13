@component('mail::message')
{{-- Custom CSS untuk styling profesional --}}
<style>
    body { font-family: Arial, sans-serif; color: #333; }
    .logo-section { text-align: center; padding: 20px 0; background: #fff; }
    .logo { max-width: 150px; height: auto; }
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
        display: flex;
        align-items: center;
    }
    .icon {
        width: 20px;
        height: 20px;
        margin-right: 10px;
        flex-shrink: 0;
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
    .notes-list li {
        margin: 5px 0;
        display: flex;
        align-items: flex-start;
    }
    .notes-list .icon {
        margin-top: 2px;
    }
</style>

{{-- Logo Section --}}
<div class="logo-section">
    <img src="{{ asset('images/logo.png') }}" alt="Logo Perpustakaan SMKN 40 Jakarta" class="logo">
</div>

<div class="header-section">
    <h1 class="header-title">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="#fff" viewBox="0 0 24 24" width="30" height="30">
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
        </svg>
        Akun Disetujui!
    </h1>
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
        <li>
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="#ff6b35" viewBox="0 0 24 24" width="20" height="20">
                <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
            </svg>
            <strong>Email:</strong> {{ $user->email }}
        </li>
        <li>
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="#ff6b35" viewBox="0 0 24 24" width="20" height="20">
                <path d="M12 17a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm6-7V7a6 6 0 0 0-12 0v3a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2zm-8-3a4 4 0 0 1 8 0v3H6V7zm10 13H4v-8h16v8z"/>
            </svg>
            <strong>Password:</strong> (Password yang Anda daftarkan)
        </li>
    </ul>
</div>

@component('mail::button', ['url' => route('login'), 'color' => 'success'])
    <svg xmlns="http://www.w3.org/2000/svg" fill="#fff" viewBox="0 0 24 24" width="16" height="16" style="vertical-align: middle; margin-right: 5px;">
        <path d="M8 5v14l11-7z"/>
    </svg>
    Login Sekarang
@endcomponent

<div class="divider"></div>

**Catatan Penting:**

<div style="background: #fff8f5; border-radius: 8px; padding: 15px; border: 1px solid #ffe4d6;">
    <ul class="notes-list" style="color: #666; margin: 0; padding: 0; list-style: none;">
        <li>
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="#ff6b35" viewBox="0 0 24 24" width="16" height="16">
                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
            </svg>
            Email ini adalah pemberitahuan resmi dari <span class="highlight-text">Perpustakaan SMKN 40 Jakarta</span>
        </li>
        <li>
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="#ff6b35" viewBox="0 0 24 24" width="16" height="16">
                <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
            </svg>
            Jika Anda mengalami kesulitan login, silakan hubungi petugas perpustakaan
        </li>
        <li>
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="#ff6b35" viewBox="0 0 24 24" width="16" height="16">
                <path d="M17 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V7l-4-4zm-5 16c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm3-10H5V7h10v2z"/>
            </svg>
            Harap simpan email ini sebagai referensi untuk akses mendatang
        </li>
    </ul>
</div>

<div class="footer-section">
    <p style="margin: 0; color: #666;">Hormat kami,</p>
    <p class="school-name">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#ff6b35" viewBox="0 0 24 24" width="20" height="20" style="vertical-align: middle; margin-right: 5px;">
            <path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/>
        </svg>
        Tim Perpustakaan SMKN 40 Jakarta
    </p>
    <p style="margin: 10px 0 0 0; color: #888; font-size: 14px;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#ff6b35" viewBox="0 0 24 24" width="16" height="16" style="vertical-align: middle; margin-right: 5px;">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
        </svg>
        Website: <a href="{{ config('app.url') }}" style="color: #ff6b35; text-decoration: none;">{{ config('app.url') }}</a>
    </p>
</div>

@endcomponent