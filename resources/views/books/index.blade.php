@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    {{ __('Daftar Buku') }}
</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header Actions -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Koleksi Buku</h3>
                <p class="text-sm text-gray-600">Lihat koleksi buku yang tersedia di perpustakaan</p>
            </div>
            @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isStaff()))
                <a href="{{ route('books.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-md font-medium hover:bg-blue-700 transition duration-300 flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Buku
                </a>
            @endif
        </div>

        <!-- Books Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($books as $book)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                <!-- Book Cover -->
                <div class="h-48 bg-gray-200 flex items-center justify-center">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                             class="w-full h-full object-cover">
                    @else
                        <i class="fas fa-book text-6xl text-gray-400"></i>
                    @endif
                </div>

                <!-- Book Info -->
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">{{ $book->title }}</h3>
                    <p class="text-sm text-gray-600 mb-1">Penulis: {{ $book->author->name }}</p>
                    <p class="text-sm text-gray-600 mb-1">Kategori: {{ $book->category->name }}</p>
                    <p class="text-sm text-gray-500 mb-3">Tahun: {{ $book->published_year }}</p>

                    <!-- Status -->
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-medium {{ $book->isAvailable() ? 'text-green-600' : 'text-red-600' }}">
                            {{ $book->isAvailable() ? 'Tersedia' : 'Dipinjam' }}
                        </span>
                        <span class="text-sm text-gray-500">Stok: {{ $book->available_stock }}</span>
                    </div>

                    <!-- Actions -->
                    <div class="flex space-x-2">
                        <a href="{{ route('books.show', $book) }}"
                           class="flex-1 bg-gray-100 text-gray-700 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-200 transition duration-300 text-center">
                            Lihat
                        </a>
                        @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isStaff()))
                            <a href="{{ route('books.edit', $book) }}"
                               class="bg-yellow-100 text-yellow-700 px-3 py-2 rounded-md text-sm font-medium hover:bg-yellow-200 transition duration-300 text-center">
                                Edit
                            </a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-100 text-red-700 px-3 py-2 rounded-md text-sm font-medium hover:bg-red-200 transition duration-300">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full">
                <div class="text-center py-12">
                    <i class="fas fa-book text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada buku</h3>
                    <p class="text-gray-600 mb-4">Mulai tambahkan buku pertama ke perpustakaan</p>
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isStaff()))
                        <a href="{{ route('books.create') }}"
                           class="bg-blue-600 text-white px-6 py-3 rounded-md font-medium hover:bg-blue-700 transition duration-300">
                            Tambah Buku Pertama
                        </a>
                    @endif
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($books->hasPages())
        <div class="mt-8">
            {{ $books->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
