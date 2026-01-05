@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    {{ __('Detail Kategori') }}
</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Category Info -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
                    <div class="flex space-x-2">
                        @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isStaff()))
                            <a href="{{ route('categories.edit', $category) }}"
                               class="bg-yellow-600 text-white px-4 py-2 rounded-md font-medium hover:bg-yellow-700 transition duration-300">
                                <i class="fas fa-edit mr-2"></i>Edit
                            </a>
                        @endif
                        <a href="{{ route('categories.index') }}"
                           class="bg-gray-600 text-white px-4 py-2 rounded-md font-medium hover:bg-gray-700 transition duration-300">
                            <i class="fas fa-arrow-left mr-2"></i>Kembali
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Jumlah Buku</h3>
                        <p class="text-lg text-gray-900">{{ $category->books->count() }} buku</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Dibuat Pada</h3>
                        <p class="text-lg text-gray-900">{{ $category->created_at->format('d F Y') }}</p>
                    </div>
                </div>

                @if($category->description)
                <div class="mt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Deskripsi</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $category->description }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Books in Category -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Buku dalam Kategori Ini</h3>

                @if($category->books->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($category->books as $book)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-300">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                         class="w-16 h-20 object-cover rounded">
                                @else
                                    <div class="w-16 h-20 bg-gray-200 rounded flex items-center justify-center">
                                        <i class="fas fa-book text-gray-400"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-medium text-gray-900 truncate">{{ $book->title }}</h4>
                                <p class="text-sm text-gray-600">{{ $book->author->name }}</p>
                                <p class="text-xs text-gray-500">ISBN: {{ $book->isbn }}</p>
                                <p class="text-xs text-gray-500">Tahun: {{ $book->published_year }}</p>
                                <div class="mt-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $book->isAvailable() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $book->isAvailable() ? 'Tersedia' : 'Dipinjam' }}
                                    </span>
                                </div>
                                <div class="mt-2">
                                    <a href="{{ route('books.show', $book) }}"
                                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        Lihat Detail →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <i class="fas fa-book text-4xl text-gray-300 mb-4"></i>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Belum ada buku</h4>
                    <p class="text-gray-600">Kategori ini belum memiliki buku yang terdaftar</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
