<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - SMKN 40 Jakarta</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>
    <div
        class="min-h-screen bg-gradient-to-br from-orange-50 to-orange-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div
                    class="mx-auto h-16 w-16 bg-gradient-to-r from-[#F97A00] to-orange-600 rounded-full flex items-center justify-center mb-4 shadow-lg">
                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                        </path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Daftar Anggota</h2>
                <h3 class="text-xl font-semibold text-[#F97A00] mb-2">SMKN 40 Jakarta</h3>
                <p class="text-gray-600">{{ __('Pendaftaran Anggota Perpustakaan SMKN 40 Jakarta') }}</p>
            </div>

            <!-- Registration Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-orange-100">
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Name -->
                    <div class="relative">
                        <x-input-label for="name" :value="__('Nama Lengkap')" class="text-gray-700 font-medium mb-2" />
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <x-text-input id="name"
                                class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F97A00] focus:border-[#F97A00] transition duration-200 ease-in-out bg-gray-50 focus:bg-white"
                                type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                                placeholder="Masukkan nama lengkap Anda" />
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Email Address -->
                    <div class="relative">
                        <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-medium" />
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                    </path>
                                </svg>
                            </div>
                            <x-text-input id="email"
                                class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F97A00] focus:border-[#F97A00] transition duration-200 ease-in-out bg-gray-50 focus:bg-white"
                                type="email" name="email" :value="old('email')" required autocomplete="username"
                                placeholder="Masukkan email Anda" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
                    </div>
                    <div class="flex items-start space-x-2">
                        <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-sm text-gray-600">
                            Gunakan Email aktif Anda untuk menerima notifikasi pendaftaran anda disetujui
                        </p>
                    </div>

                    <!-- Password -->
                    <div class="relative">
                        <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-medium mb-2" />
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </div>
                            <x-text-input id="password"
                                class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F97A00] focus:border-[#F97A00] transition duration-200 ease-in-out bg-gray-50 focus:bg-white"
                                type="password" name="password" required autocomplete="new-password"
                                placeholder="Buat password yang kuat" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="relative">
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')"
                            class="text-gray-700 font-medium mb-2" />
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <x-text-input id="password_confirmation"
                                class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F97A00] focus:border-[#F97A00] transition duration-200 ease-in-out bg-gray-50 focus:bg-white"
                                type="password" name="password_confirmation" required autocomplete="new-password"
                                placeholder="Ulangi password Anda" />
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')"
                            class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Role Selection -->
                    <div class="relative">
                        <x-input-label for="role" :value="__('Status')" class="text-gray-700 font-medium mb-2" />
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                            </div>
                            <select id="role" name="role"
                                class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F97A00] focus:border-[#F97A00] transition duration-200 ease-in-out bg-gray-50 focus:bg-white appearance-none"
                                required>
                                <option value="">Pilih Status Anda</option>
                                <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>👨‍🎓 Siswa
                                </option>
                                <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>👨‍🏫 Guru
                                </option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('role')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- ID Card Upload -->
                    <div class="relative">
                        <x-input-label for="id_card_image" :value="__('Bukti Kartu Pelajar/Kartu Guru')"
                            class="text-gray-700 font-medium mb-2" />

                        <!-- Upload Area -->
                        <div id="upload-area"
                            class="relative border-2 border-dashed border-orange-200 rounded-lg p-6 hover:border-[#F97A00] transition-colors duration-200 bg-orange-50/50">
                            <div class="text-center">
                                <!-- Upload Icon -->
                                <svg id="upload-icon" class="mx-auto h-12 w-12 text-[#F97A00] mb-4" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                    </path>
                                </svg>

                                <!-- Upload Button -->
                                <div class="text-sm text-gray-600 mb-2">
                                    <label for="id_card_image"
                                        class="relative cursor-pointer bg-white rounded-md font-medium text-[#F97A00] hover:text-orange-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-[#F97A00] px-3 py-1">
                                        <span>Upload file</span>
                                        <input id="id_card_image" name="id_card_image" type="file" accept="image/*"
                                            required onchange="showFileName(this)" class="sr-only">
                                    </label>
                                    <span class="pl-1">atau drag and drop</span>
                                </div>

                                <!-- File Size Info -->
                                <p id="file-info" class="text-xs text-gray-500">PNG, JPG, GIF sampai 2MB</p>

                                <!-- Upload Success Message -->
                                <div id="upload-success" class="hidden mt-3">
                                    <div class="flex items-center justify-center space-x-1 text-green-600">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span id="file-name" class="text-sm font-medium"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Help Text -->
                        <div class="mt-2 flex items-start space-x-2">
                            <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <p class="text-sm text-gray-600">
                                Upload foto kartu pelajar/kartu guru SMKN 40 sebagai bukti identitas
                            </p>
                        </div>

                        <!-- Error Messages -->
                        <x-input-error :messages="$errors->get('id_card_image')" class="mt-2 text-sm text-red-600" />
                    </div>

                    <!-- Register Button -->
                    <div class="space-y-4">
                        <x-primary-button
                            class="w-full justify-center py-3 px-4 bg-gradient-to-r from-[#F97A00] to-orange-600 hover:from-orange-600 hover:to-[#F97A00] text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 ease-in-out focus:ring-4 focus:ring-orange-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                </path>
                            </svg>
                            {{ __('Daftar Sekarang') }}
                        </x-primary-button>

                        <!-- Divider -->
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-white text-gray-500">atau</span>
                            </div>
                        </div>

                        <!-- Login Link -->
                        <div class="text-center">
                            <a class="inline-flex items-center text-sm text-gray-600 hover:text-[#F97A00] font-medium transition duration-200 group"
                                href="{{ route('login') }}">
                                {{ __('Sudah punya akun? Login di sini') }}
                            </a>
                        </div>
                        <div class="text-center mt-4">
                            <a class="inline-flex items-center text-sm text-gray-600 hover:text-[#F97A00] font-medium transition duration-200 group"
                                href="{{ route('books.index') }}">
                                <svg class="w-4 h-4 mr-1 group-hover:text-[#F97A00]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                                {{ __('Lihat Koleksi Buku (Tamu)') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="text-center">
                <p class="text-sm text-gray-500">
                    © 2024 SMKN 40 Jakarta. Semua hak dilindungi.
                </p>
            </div>
        </div>
    </div>
    <script>
        function showFileName(input) {
            const uploadSuccess = document.getElementById('upload-success');
            const fileName = document.getElementById('file-name');
            const uploadArea = document.getElementById('upload-area');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                const fileSize = (file.size / 1024 / 1024).toFixed(2);

                // Show success message
                fileName.textContent = `${file.name} (${fileSize} MB)`;
                uploadSuccess.classList.remove('hidden');

                // Change border color to success
                uploadArea.classList.remove('border-orange-200');
                uploadArea.classList.add('border-green-200');
            } else {
                uploadSuccess.classList.add('hidden');
                uploadArea.classList.remove('border-green-200');
                uploadArea.classList.add('border-orange-200');
            }
        }
    </script>
</body>

</html>