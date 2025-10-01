@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold mb-4">Tambah Buku</h1>
    <div class="bg-white p-6 rounded shadow">
        @livewire('admin.book-form')
    </div>
</div>
@endsection