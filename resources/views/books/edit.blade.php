@extends('layouts.app')

@section('title', 'Edit Buku - LoveReader')

@section('content')
<section class="max-w-2xl mx-auto fade-enter">
    <div class="mb-12">
        <a href="{{ route('books.show', $book) }}" class="flex items-center gap-2 text-stone-400 hover:text-stone-900 transition-all mb-6">
            <i data-lucide="chevron-left" class="w-4 h-4"></i>
            <span class="text-[10px] uppercase tracking-widest font-bold">Kembali ke Buku</span>
        </a>
        <h2 class="text-5xl font-serif-premium italic">Edit Koleksi.</h2>
        <p class="text-stone-500 mt-2 font-light">Perbarui informasi buku ini.</p>
    </div>

    <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="grid md:grid-cols-2 gap-8">
            <div class="space-y-2">
                <label class="text-[10px] uppercase tracking-[0.2em] font-semibold opacity-60">Judul Buku</label>
                <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required placeholder="Contoh: Secangkir Kopi" class="w-full bg-transparent border-b border-stone-200 dark:border-stone-800 py-3 text-sm transition-all">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="space-y-2">
                <label class="text-[10px] uppercase tracking-[0.2em] font-semibold opacity-60">Nama Penulis</label>
                <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" placeholder="Siapa penulisnya?" class="w-full bg-transparent border-b border-stone-200 dark:border-stone-800 py-3 text-sm transition-all">
                @error('author')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-[10px] uppercase tracking-[0.2em] font-semibold opacity-60">Deskripsi</label>
            <textarea id="description" name="description" rows="3" placeholder="Ceritakan sedikit tentang buku ini..." class="w-full bg-transparent border-b border-stone-200 dark:border-stone-800 py-3 text-sm transition-all resize-none">{{ old('description', $book->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-4">
            <label class="text-[10px] uppercase tracking-[0.2em] font-semibold opacity-60">Cover Buku (Opsional)</label>
            <div class="border-2 border-dashed border-stone-200 dark:border-stone-800 rounded-sm p-8 text-center hover:border-stone-400 transition-all group cursor-pointer relative">
                <input type="file" id="cover_image" name="cover_image" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewCover(event)">
                <i data-lucide="image" class="w-6 h-6 mx-auto mb-2 text-stone-300 group-hover:text-stone-500 transition-colors"></i>
                <p class="text-xs text-stone-500">Klik untuk upload cover baru</p>
                <div id="cover-preview" class="mt-4 {{ $book->cover_image ? '' : 'hidden' }}">
                    <img id="cover-img" src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : '' }}" class="max-w-full h-24 object-cover rounded mx-auto">
                </div>
            </div>
            @error('cover_image')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-4">
            <label class="text-[10px] uppercase tracking-[0.2em] font-semibold opacity-60">File PDF</label>
            <div class="border-2 border-dashed border-stone-200 dark:border-stone-800 rounded-sm p-8 text-center hover:border-stone-400 transition-all group cursor-pointer relative">
                <input type="file" id="file" name="file" accept=".pdf" class="absolute inset-0 opacity-0 cursor-pointer" onchange="updateFileName(event)">
                <i data-lucide="upload-cloud" class="w-6 h-6 mx-auto mb-2 text-stone-300 group-hover:text-stone-500 transition-colors"></i>
                <p class="text-xs text-stone-500" id="file-name-display">Klik untuk upload PDF baru</p>
                @if($book->file_path)
                    <p class="text-xs text-green-600 mt-2">File saat ini: {{ basename($book->file_path) }}</p>
                @endif
            </div>
            @error('file')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4 space-y-4">
            <button type="submit" class="w-full bg-stone-900 dark:bg-stone-100 text-white dark:text-stone-900 py-4 text-xs uppercase tracking-[0.3em] font-bold hover:shadow-lg transition-all">
                Update Koleksi
            </button>

            <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 text-white py-3 text-xs uppercase tracking-[0.3em] font-bold hover:bg-red-700 transition-all">
                    Hapus Buku
                </button>
            </form>
        </div>
    </form>
</section>

<script>
    function previewCover(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('cover-img').src = e.target.result;
                document.getElementById('cover-preview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    function updateFileName(event) {
        const file = event.target.files[0];
        if (file) {
            document.getElementById('file-name-display').textContent = file.name;
        }
    }

    // Initialize Lucide icons
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
    });
</script>
@endsection