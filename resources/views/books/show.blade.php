@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    {{ __('Detail Buku') }}
</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row">
                    <!-- Book Cover -->
                    <div class="lg:w-1/3 mb-6 lg:mb-0 lg:mr-6">
                        <div class="h-80 bg-gray-200 rounded-lg flex items-center justify-center">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                     class="w-full h-full object-cover rounded-lg">
                            @else
                                <i class="fas fa-book text-8xl text-gray-400"></i>
                            @endif
                        </div>
                    </div>

                    <!-- Book Details -->
                    <div class="lg:w-2/3">
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $book->title }}</h1>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Penulis</h3>
                                <p class="text-lg text-gray-900">{{ $book->author->name }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Kategori</h3>
                                <p class="text-lg text-gray-900">{{ $book->category->name }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">ISBN</h3>
                                <p class="text-lg text-gray-900">{{ $book->isbn }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Tahun Terbit</h3>
                                <p class="text-lg text-gray-900">{{ $book->published_year }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Stok</h3>
                                <p class="text-lg text-gray-900">{{ $book->stock_quantity }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Status</h3>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $book->isAvailable() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $book->isAvailable() ? 'Tersedia' : 'Dipinjam' }}
                                </span>
                            </div>
                        </div>

                        @if($book->description)
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Deskripsi</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $book->description }}</p>
                        </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex flex-wrap gap-3">
                            @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isStaff()))
                                <a href="{{ route('books.edit', $book) }}"
                                   class="bg-yellow-600 text-white px-4 py-2 rounded-md font-medium hover:bg-yellow-700 transition duration-300">
                                    <i class="fas fa-edit mr-2"></i>Edit Buku
                                </a>
                            @endif
                            @if($book->isAvailable())
                            <a href="{{ route('loans.create') }}?book_id={{ $book->id }}"
                               class="bg-green-600 text-white px-4 py-2 rounded-md font-medium hover:bg-green-700 transition duration-300">
                                <i class="fas fa-hand-paper mr-2"></i>Pinjam Buku
                            </a>
                            @endif
                            <a href="{{ route('books.index') }}"
                               class="bg-gray-600 text-white px-4 py-2 rounded-md font-medium hover:bg-gray-700 transition duration-300">
                                <i class="fas fa-arrow-left mr-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Loans -->
        @if($book->loans->count() > 0)
        <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Riwayat Peminjaman</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Kembali</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($book->loans as $loan)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loan->borrower_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loan->loan_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $loan->return_date ? $loan->return_date->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $loan->status === 'borrowed' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $loan->status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
