@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-purple-700 text-white">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl md:text-6xl">
                Selamat Datang di Perpustakaan Digital
            </h1>
            <p class="mt-6 max-w-3xl mx-auto text-xl">
                Temukan ribuan buku dari berbagai kategori dan penulis terkemuka. Kelola koleksi perpustakaan Anda dengan mudah dan efisien.
            </p>
            <div class="mt-10">
                <a href="{{ route('books.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-md font-medium hover:bg-gray-50 transition duration-300">
                    Jelajahi Buku
                </a>
                <a href="{{ route('dashboard') }}" class="ml-4 bg-blue-500 text-white px-8 py-3 rounded-md font-medium hover:bg-blue-400 transition duration-300">
                    Dashboard Admin
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900">Fitur Utama</h2>
            <p class="mt-4 text-lg text-gray-600">Sistem perpustakaan lengkap untuk mengelola buku, penulis, dan peminjaman</p>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <i class="fas fa-book text-4xl text-blue-600 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900">Manajemen Buku</h3>
                <p class="mt-2 text-gray-600">Tambah, edit, dan hapus buku dengan informasi lengkap</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <i class="fas fa-user text-4xl text-green-600 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900">Data Penulis</h3>
                <p class="mt-2 text-gray-600">Kelola informasi penulis dan biografi mereka</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <i class="fas fa-tags text-4xl text-purple-600 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900">Kategori Buku</h3>
                <p class="mt-2 text-gray-600">Organisir buku berdasarkan kategori yang berbeda</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <i class="fas fa-handshake text-4xl text-orange-600 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900">Peminjaman</h3>
                <p class="mt-2 text-gray-600">Lacak peminjaman dan pengembalian buku</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Books Section -->
@if(isset($books) && $books->count() > 0)
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900">Buku Terbaru</h2>
            <p class="mt-4 text-lg text-gray-600">Jelajahi koleksi buku terbaru kami</p>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach($books as $book)
            <div class="bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                <div class="h-48 bg-gray-200 flex items-center justify-center">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    @else
                        <i class="fas fa-book text-6xl text-gray-400"></i>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $book->title }}</h3>
                    <p class="text-sm text-gray-600 mb-2">Oleh: {{ $book->author->name }}</p>
                    <p class="text-sm text-gray-600 mb-4">Kategori: {{ $book->category->name }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Tahun: {{ $book->published_year }}</span>
                        <span class="text-sm font-medium {{ $book->isAvailable() ? 'text-green-600' : 'text-red-600' }}">
                            {{ $book->isAvailable() ? 'Tersedia' : 'Dipinjam' }}
                        </span>
                    </div>
                    <a href="{{ route('books.show', $book) }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition duration-300">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('books.index') }}" class="bg-blue-600 text-white px-8 py-3 rounded-md font-medium hover:bg-blue-700 transition duration-300">
                Lihat Semua Buku
            </a>
        </div>
    </div>
</div>
@endif

<!-- Stats Section -->
<div class="py-16 bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold">Statistik Perpustakaan</h2>
            <p class="mt-4 text-lg text-gray-300">Data terkini dari sistem perpustakaan kami</p>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-4">
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-400">{{ \App\Models\Book::count() }}</div>
                <div class="mt-2 text-lg">Total Buku</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-green-400">{{ \App\Models\Author::count() }}</div>
                <div class="mt-2 text-lg">Penulis</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-purple-400">{{ \App\Models\Category::count() }}</div>
                <div class="mt-2 text-lg">Kategori</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-orange-400">{{ \App\Models\Loan::where('status', 'borrowed')->count() }}</div>
                <div class="mt-2 text-lg">Buku Dipinjam</div>
            </div>
        </div>
    </div>
</div>
@endsection
