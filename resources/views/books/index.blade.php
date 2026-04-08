@extends('layouts.app')

@section('title', 'LoveReader - Premium Reading Experience')

@section('content')
<section class="fade-enter">
    <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
        <div class="max-w-xl">
            <h2 class="text-5xl md:text-6xl font-serif-premium mb-6 leading-tight">Selamat membaca,<br><span class="text-stone-400 italic">hari ini cukup tenang.</span></h2>
            <p class="text-stone-500 dark:text-stone-400 leading-relaxed font-light">Koleksi buku terpilih untuk menemani waktu istirahatmu.</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-12">
        @forelse($books as $book)
        <div class="group cursor-pointer" onclick="window.location.href='{{ route('books.show', $book) }}'">
            <div class="aspect-[2/3] bg-stone-100 dark:bg-stone-900 overflow-hidden mb-6 book-shadow relative">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition-opacity duration-700">
                @else
                    <img src="https://images.unsplash.com/photo-1543004218-2bc3500d9d5f?auto=format&fit=crop&q=80&w=600" alt="Book" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition-opacity duration-700">
                @endif
            </div>
            <p class="text-[10px] uppercase tracking-[0.2em] text-stone-400 mb-1">E-Book / PDF</p>
            <h3 class="font-serif-premium text-2xl group-hover:text-stone-500 transition-colors">{{ $book->title }}</h3>
            <p class="text-xs text-stone-500 italic mt-1 font-light">{{ $book->author ?? 'Unknown Author' }}</p>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i data-lucide="book-x" class="w-16 h-16 text-stone-300 mx-auto mb-4"></i>
            <h3 class="text-xl font-bold text-stone-600 dark:text-stone-400 mb-2">Belum ada buku</h3>
            <p class="text-stone-500 mb-4">Mari tambahkan buku pertama ke koleksi!</p>
            <a href="{{ route('books.create') }}" class="inline-flex items-center gap-2 bg-stone-900 dark:bg-stone-100 text-white dark:text-stone-900 px-6 py-3 rounded-sm font-medium hover:shadow-lg transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Buku Pertama
            </a>
        </div>
        @endforelse
    </div>
</section>
@endsection