<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PATCH')

    <!-- Foto Profil -->
    <div>
        <x-input-label for="profile_photo" :value="__('Foto Profil')" />
        @if(auth()->user()->profile_photo)
            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" class="w-24 h-24 rounded-full mb-2 object-cover" alt="Foto Profil">
        @endif
        <input id="profile_photo" name="profile_photo" type="file" accept="image/*" class="block mt-1 w-full" />
        <x-input-error :messages="$errors->get('profile_photo')" class="mt-2" />
    </div>

    <!-- Nama -->
    <div>
        <x-input-label for="name" :value="__('Nama Lengkap')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', auth()->user()->name)" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <!-- Email -->
    <div>
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', auth()->user()->email)" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    @if(auth()->user()->role === 'student')
        <!-- Kelas -->
        <div>
            <x-input-label for="class" :value="__('Kelas')" />
            <select id="class" name="class" class="mt-1 block w-full" required>
                <option value="">Pilih Kelas</option>
                @foreach(['X','XI','XII'] as $kelas)
                    <option value="{{ $kelas }}" {{ old('class', auth()->user()->class) == $kelas ? 'selected' : '' }}>{{ $kelas }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('class')" class="mt-2" />
        </div>

        <!-- Jurusan -->
        <div>
            <x-input-label for="major" :value="__('Jurusan')" />
            <select id="major" name="major" class="mt-1 block w-full" required>
                <option value="">Pilih Jurusan</option>
                @foreach(['RPL','DKV 1','DKV 2','BR','MP','AK'] as $jurusan)
                    <option value="{{ $jurusan }}" {{ old('major', auth()->user()->major) == $jurusan ? 'selected' : '' }}>{{ $jurusan }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('major')" class="mt-2" />
        </div>

        <!-- NISN -->
        <div>
            <x-input-label for="nisn" :value="__('NISN')" />
            <x-text-input id="nisn" name="nisn" type="text" class="mt-1 block w-full" :value="old('nisn', auth()->user()->nisn)" required />
            <x-input-error :messages="$errors->get('nisn')" class="mt-2" />
        </div>
    @elseif(auth()->user()->role === 'teacher')
        <!-- NIM -->
        <div>
            <x-input-label for="nim_nip" :value="__('NIM')" />
            <x-text-input id="nim_nip" name="nim_nip" type="text" class="mt-1 block w-full" :value="old('nim_nip', auth()->user()->nim_nip)" required />
            <x-input-error :messages="$errors->get('nim_nip')" class="mt-2" />
        </div>
    @endif

    <div class="flex items-center gap-4">
        <x-primary-button>{{ __('Simpan') }}</x-primary-button>
        @if (session('status') === 'profile-updated')
            <p class="text-sm text-gray-600">{{ __('Berhasil disimpan.') }}</p>
        @endif
    </div>
</form>