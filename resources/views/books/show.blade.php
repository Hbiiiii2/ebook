@extends('layouts.app')

@section('title', $book->title . ' - LoveReader')

@section('content')
<div class="max-w-[900px] mx-auto fade-enter">
    <div class="flex justify-between items-center mb-12 border-b border-stone-100 dark:border-stone-900 pb-8">
        <a href="{{ route('books.index') }}" class="flex items-center gap-3 text-stone-400 hover:text-stone-900 dark:hover:text-white transition-all group">
            <i data-lucide="arrow-left" class="w-5 h-5 group-hover:-translate-x-1 transition-transform"></i>
            <span class="text-xs uppercase tracking-widest">Kembali</span>
        </a>
        <div class="text-center">
            <h3 id="book-title-display" class="font-serif-premium text-3xl">{{ $book->title }}</h3>
            <p class="text-[10px] uppercase tracking-[0.3em] text-stone-400 mt-2">Progress: <span id="progress-percent">0</span>%</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('books.edit', $book) }}" class="text-stone-400 hover:text-stone-900">
                <i data-lucide="edit" class="w-5 h-5"></i>
            </a>
        </div>
    </div>

    <div class="flex justify-center bg-white dark:bg-[#1a1a1a] p-4 md:p-12 shadow-2xl rounded-sm mb-6">
        <canvas id="pdf-render"></canvas>
    </div>

    <div id="pdf-debug" class="max-w-[900px] mx-auto text-sm"></div>

    <div class="fixed bottom-12 left-1/2 -translate-x-1/2 flex items-center gap-10 bg-white/80 dark:bg-stone-900/80 backdrop-blur-md px-10 py-5 rounded-full border border-stone-100 dark:border-stone-800 shadow-xl z-50">
        <button onclick="onPrevPage()" class="text-stone-400 hover:text-stone-900"><i data-lucide="chevron-left" class="w-6 h-6"></i></button>
        <div class="flex flex-col items-center min-w-[100px]">
            <span class="text-[10px] font-bold text-stone-300 uppercase tracking-tighter mb-1">Halaman</span>
            <div class="flex items-baseline gap-1">
                <span id="page-num" class="text-lg font-serif-premium font-bold">1</span>
                <span class="text-stone-300 text-xs">/</span>
                <span id="page-count" class="text-stone-400 text-xs">0</span>
            </div>
        </div>
        <button onclick="onNextPage()" class="text-stone-400 hover:text-stone-900"><i data-lucide="chevron-right" class="w-6 h-6"></i></button>
        <div class="h-6 w-px bg-stone-200 dark:bg-stone-800"></div>
        <div class="flex gap-4">
            <button onclick="zoomOut()" class="text-stone-400 hover:text-stone-900"><i data-lucide="minus" class="w-4 h-4"></i></button>
            <button onclick="zoomIn()" class="text-stone-400 hover:text-stone-900"><i data-lucide="plus" class="w-4 h-4"></i></button>
        </div>
    </div>
</div>

<script>
    // Load PDF when page loads
    document.addEventListener('DOMContentLoaded', function() {
        loadPDF('{{ asset('storage/' . $book->file_path) }}', '{{ $book->title }}', '{{ $book->author ?? 'Unknown Author' }}');
    });
</script>
@endsection