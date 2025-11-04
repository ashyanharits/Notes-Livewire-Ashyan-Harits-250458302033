@extends('layouts.app')

@section('title', 'Notes - Livewire')

@section('content')
{{-- Latar belakang dengan pola titik-titik halus --}}
<main class="min-h-screen pt-24 bg-gray-50 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:16px_16px]">

    {{-- Hero Section untuk Notes --}}
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-6xl sm:text-7xl font-extrabold tracking-tight text-gray-900 leading-tight">
            📒 Catatanmu.
            {{-- Teks dengan efek gradient yang menarik --}}
            <span class="bg-gradient-to-r from-indigo-600 to-purple-500 bg-clip-text text-transparent">
                Selalu Rapi.
            </span>
        </h1>
        <p class="mt-6 max-w-3xl mx-auto text-lg text-gray-600 leading-relaxed">
            Semua idemu tersimpan dengan aman dan terorganisir.
            Tulis, simpan, dan akses kapan saja, di mana saja dengan mudah.
        </p>
    </div>

    {{-- Section Notes --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        {{-- Kontainer dengan shadow yang lebih modern dan transisi --}}
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 sm:p-8 shadow-2xl shadow-indigo-200/50 border border-gray-100 transition-shadow duration-300 hover:shadow-indigo-200/80">
            
            {{-- Memuat Component Livewire Notes --}}
            @livewire('notes.list-notes')

        </div>
    </div>

</main>

{{-- Footer yang konsisten --}}
<footer class="bg-white border-t border-gray-100 mt-20">
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500">
        <p>&copy; {{ date('Y') }} Notes App. All rights reserved.</p>
        <div class="mt-4 sm:mt-0 flex space-x-6">
            <a href="#" class="hover:text-indigo-600 transition-colors">Ketentuan</a>
            <a href="#" class="hover:text-indigo-600 transition-colors">Privasi</a>
            <a href="#" class="hover:text-indigo-600 transition-colors">Kontak</a>
        </div>
    </div>
</footer>
@endsection
