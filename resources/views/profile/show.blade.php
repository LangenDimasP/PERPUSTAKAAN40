@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Profil Kamu</h1>
    <div class="bg-white p-6 rounded shadow mb-6">
        <h2 class="text-lg font-bold mb-2">Informasi Profil</h2>
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <!-- Foto Profil -->
<div class="mb-4">
    <label class="block text-sm font-medium">Foto Profil</label>
    @if ($user->profile_photo)
        <img src="{{ asset('storage/' . $user->profile_photo) }}" 
             class="w-24 h-24 rounded-full mb-2 object-cover" 
             alt="Foto Profil">
    @endif
    
    <!-- File Input Options -->
    <div class="space-y-3">
        <!-- Camera Input -->
        <input type="file" 
               id="cameraInput" 
               name="profile_photo" 
               accept="image/*"
               capture="environment"
               class="hidden"
               onchange="showImageCropper(this)">
    
        <!-- Gallery Input -->
        <input type="file" 
               id="galleryInput" 
               name="profile_photo" 
               accept="image/*"
               class="hidden"
               onchange="showImageCropper(this)">
    
        <!-- Upload Buttons -->
        <div class="flex flex-wrap gap-2">
            <button type="button" 
                    onclick="document.getElementById('cameraInput').click()" 
                    class="flex items-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-camera mr-2"></i>
                Ambil Foto
            </button>
    
            <button type="button" 
                    onclick="document.getElementById('galleryInput').click()" 
                    class="flex items-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-images mr-2"></i>
                Dari Galeri
            </button>
        </div>
    </div>

    <!-- Cropper Modal -->
    <div id="cropperModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="bg-white rounded-lg max-w-2xl mx-auto mt-20 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Sesuaikan Foto</h3>
                <button onclick="closeCropperModal()" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="mb-4">
                <div class="max-h-96 overflow-hidden">
                    <img id="cropperImage" src="" alt="Image to crop">
                </div>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" 
                        onclick="closeCropperModal()" 
                        class="px-4 py-2 text-gray-600 hover:text-gray-800">
                    Batal
                </button>
                <button type="button" 
                        onclick="cropAndUpload()" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden input for cropped image -->
    <input type="hidden" id="croppedImageData" name="cropped_photo">
    
    @error('profile_photo')
        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
    @enderror
</div>

            @php
                $locked = $user->role === 'student' && $user->name && $user->email && $user->class && $user->major && $user->nisn;
            @endphp

            <!-- Nama -->
            <div class="mb-4">
                <label class="block text-sm font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="p-2 border rounded w-full"
                    required {{ ($user->role === 'student' && $locked) ? 'readonly' : '' }}>
                @error('name')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="p-2 border rounded w-full"
                    required {{ ($user->role === 'student' && $locked) ? 'readonly' : '' }}>
                @error('email')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            @if ($user->role === 'student')
                <!-- Kelas -->
                <div class="mb-4">
                    <label class="block text-sm font-medium">Kelas</label>
                    <select name="class" class="p-2 border rounded w-full" required {{ $locked ? 'disabled' : '' }}>
                        <option value="">Pilih Kelas</option>
                        @foreach(['X','XI','XII'] as $kelas)
                            <option value="{{ $kelas }}" {{ old('class', $user->class) == $kelas ? 'selected' : '' }}>{{ $kelas }}</option>
                        @endforeach
                    </select>
                    @error('class')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <!-- Jurusan -->
                <div class="mb-4">
                    <label class="block text-sm font-medium">Jurusan</label>
                    <select name="major" class="p-2 border rounded w-full" required {{ $locked ? 'disabled' : '' }}>
                        <option value="">Pilih Jurusan</option>
                        @foreach(['RPL','DKV 1','DKV 2','BR','MP','AK'] as $jurusan)
                            <option value="{{ $jurusan }}" {{ old('major', $user->major) == $jurusan ? 'selected' : '' }}>{{ $jurusan }}</option>
                        @endforeach
                    </select>
                    @error('major')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <!-- NISN -->
                <div class="mb-4">
                    <label class="block text-sm font-medium">NISN</label>
                    <input type="text" name="nisn" value="{{ old('nisn', $user->nisn) }}" class="p-2 border rounded w-full"
                        required {{ $locked ? 'readonly' : '' }}>
                    @error('nisn')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>
                @if($locked)
                    <div class="mb-4 text-yellow-700 bg-yellow-100 border border-yellow-300 rounded p-2">
                        Data profil hanya bisa diubah satu kali. Jika ada kesalahan, silakan hubungi admin.
                    </div>
                @endif
            @elseif ($user->role === 'teacher')
                <!-- NIM -->
                <div class="mb-4">
                    <label class="block text-sm font-medium">NIM</label>
                    <input type="text" name="nim_nip" value="{{ old('nim_nip', $user->nim_nip) }}" class="p-2 border rounded w-full" required>
                    @error('nim_nip')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <button type="submit" class="bg-blue-600 text-white p-2 rounded">Perbarui Profil</button>
        </form>
    </div>

    @push('scripts')
<script>
let cropper = null;

function showImageCropper(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const cropperImage = document.getElementById('cropperImage');
            cropperImage.src = e.target.result;
            
            // Initialize cropper
            if (cropper) {
                cropper.destroy();
            }
            
            cropper = new Cropper(cropperImage, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: false,
                cropBoxResizable: false,
                toggleDragModeOnDblclick: false,
            });
            
            // Show modal
            document.getElementById('cropperModal').classList.remove('hidden');
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

function closeCropperModal() {
    document.getElementById('cropperModal').classList.add('hidden');
    if (cropper) {
        cropper.destroy();
        cropper = null;
    }
}

function cropAndUpload() {
    if (!cropper) return;
    
    const canvas = cropper.getCroppedCanvas({
        width: 400,
        height: 400
    });
    
    // Get cropped image as base64 string
    const croppedImage = canvas.toDataURL('image/jpeg');
    document.getElementById('croppedImageData').value = croppedImage;
    
    // Show preview
    const previewImage = document.querySelector('.w-24.h-24.rounded-full');
    if (previewImage) {
        previewImage.src = croppedImage;
    } else {
        const newPreview = document.createElement('img');
        newPreview.src = croppedImage;
        newPreview.classList.add('w-24', 'h-24', 'rounded-full', 'mb-2', 'object-cover');
        document.querySelector('.mb-4').insertBefore(newPreview, document.getElementById('profilePhotoInput'));
    }
    
    closeCropperModal();
}
</script>
@endpush
@endsection