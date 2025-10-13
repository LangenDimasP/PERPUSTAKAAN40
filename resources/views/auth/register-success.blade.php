<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Berhasil - SMKN 40 Jakarta</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #F97A00 0%, #FF8C00 50%, #FFA500 100%);
        }

        .card-shadow {
            box-shadow: 0 25px 50px -12px rgba(249, 122, 0, 0.25);
        }

        .success-animation {
            animation: successPulse 2s ease-in-out infinite;
        }

        @keyframes successPulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .floating-particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            background: rgba(249, 122, 0, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .particle:nth-child(1) {
            width: 80px;
            height: 80px;
            left: 10%;
            animation-delay: 0s;
        }

        .particle:nth-child(2) {
            width: 60px;
            height: 60px;
            left: 20%;
            animation-delay: 1s;
        }

        .particle:nth-child(3) {
            width: 100px;
            height: 100px;
            right: 10%;
            animation-delay: 2s;
        }

        .particle:nth-child(4) {
            width: 40px;
            height: 40px;
            right: 20%;
            animation-delay: 3s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0.7;
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
                opacity: 1;
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-orange-50 to-orange-100 min-h-screen flex items-center justify-center p-4 relative">
    <!-- Floating Particles Background -->

    <!-- Main Content -->
    <div class="max-w-md w-full relative z-10">
        <!-- Success Card -->
        <div
            class="bg-white rounded-2xl shadow-2xl card-shadow overflow-hidden transform hover:scale-105 transition-all duration-300">
            <!-- Header with Icon -->
            <div class="bg-gradient-to-r from-[#F97A00] to-[#FF8C00] p-6 text-center">
                <div class="success-animation inline-block">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-12 h-12 text-[#F97A00]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">Registrasi Berhasil!</h1>
                <p class="text-orange-100">SMKN 40 Jakarta</p>
            </div>

            <!-- Content -->
            <div class="p-6">
                <!-- Success Message -->
                <div class="text-center mb-6">
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Akun Anda sedang menunggu <span class="font-semibold text-[#F97A00]">persetujuan admin</span>
                    </p>
                </div>

                <!-- Important Notice -->
                <div
                    class="bg-gradient-to-r from-orange-50 to-yellow-50 border-l-4 border-[#F97A00] rounded-r-lg p-4 mb-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-[#F97A00]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-semibold text-[#F97A00] mb-1">Penting!</h3>
                            <p class="text-sm text-gray-700 leading-relaxed">
                                Kami akan mengirimkan email pemberitahuan ke
                                <span class="font-medium text-[#F97A00]">{{ session('registered_email') }}</span>
                                setelah akun Anda disetujui.
                            </p>
                            <p class="text-xs text-gray-600 mt-2">
                                💡 Mohon cek folder <strong>Inbox</strong> dan <strong>Spam</strong> secara berkala.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <a href="{{ url('/') }}"
                        class="w-full bg-white text-[#F97A00] font-semibold py-3 px-6 rounded-lg border-2 border-[#F97A00] hover:bg-[#F97A00] hover:text-white transform hover:scale-105 transition-all duration-200 inline-block text-center">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>

        <!-- Additional Info Card -->
        <div class="mt-4 gradient-bg backdrop-blur-sm rounded-xl p-4 text-center">
            <p class="text-white text-sm">
                ⏱️ Proses persetujuan membutuhkan waktu <span class="font-semibold">1-2 hari kerja atau bisa lebih
                    cepat</span>
            </p>
        </div>
    </div>
</body>

</html>