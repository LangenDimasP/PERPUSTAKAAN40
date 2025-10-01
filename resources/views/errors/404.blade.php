@extends('layouts.app')

@section('title', '404 Not Found')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center">
    <h1 class="text-6xl font-bold text-orange-500 mb-4">404</h1>
    <h2 class="text-2xl font-semibold text-gray-800 mb-2">Page Not Found</h2>
    <p class="text-gray-500 mb-6">Halaman yang kamu cari tidak ditemukan.</p>
    <a href="{{ url('/') }}" class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition">Kembali ke Beranda</a>
</div>
@endsection