@extends('layouts.app')

@section('title', 'Dashboard - SIMLAB RPL')

@section('content')
<div class="flex items-center justify-center mt-10">
    <div class="bg-white p-10 rounded-xl shadow-lg text-center max-w-lg">
        <h1 class="text-4xl font-extrabold text-blue-700 mb-4">Selamat Datang!</h1>
        <p class="text-gray-600 mb-8">Sistem Informasi Manajemen Laboratorium Rekayasa Perangkat Lunak. Gunakan menu navigasi di atas untuk mengelola inventaris.</p>
        
        <div class="flex justify-center gap-4">
            <a href="{{ route('barang.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-md">
                📦 Kelola Data Barang
            </a>
        </div>
    </div>
</div>
@endsection