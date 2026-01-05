@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    {{ __('Detail Peminjaman') }}
</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Loan Status Banner -->
        @if($loan->status === 'borrowed')
            @if($loan->due_date < now())
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">
                                <strong>Peminjaman Terlambat!</strong> Buku ini sudah melewati tanggal jatuh tempo sejak {{ $loan->due_date->diffForHumans() }}.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-clock text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                <strong>Buku Sedang Dipinjam.</strong> Jatuh tempo pada {{ $loan->due_date->format('d F Y') }}.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        @else
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">
                            <strong>Buku Sudah Dikembalikan.</strong> Dikembalikan pada {{ $loan->return_date->format('d F Y') }}.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Book Information -->
            <div class="lg:col-span-1">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Buku</h3>

                        <div class="flex flex-col items-center text-center">
                            @if($loan->book->cover_image)
                                <img src="{{ asset('storage/' . $loan->book->cover_image) }}" alt="{{ $loan->book->title }}"
                                     class="w-32 h-40 object-cover rounded-lg shadow-md mb-4">
                            @else
                                <div class="w-32 h-40 bg-gray-200 rounded-lg flex items-center justify-center mb-4">
                                    <i class="fas fa-book text-4xl text-gray-400"></i>
                                </div>
                            @endif

                            <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $loan->book->title }}</h4>
                            <p class="text-sm text-gray-600 mb-1">Penulis: {{ $loan->book->author->name }}</p>
                            <p class="text-sm text-gray-600 mb-1">Kategori: {{ $loan->book->category->name }}</p>
                            <p class="text-sm text-gray-500">ISBN: {{ $loan->book->isbn }}</p>

                            <div class="mt-4">
                                <a href="{{ route('books.show', $loan->book) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Lihat Detail Buku →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loan Details -->
            <div class="lg:col-span-2">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-medium text-gray-900">Detail Peminjaman</h3>
                            <div class="flex space-x-2">
                                @if($loan->status === 'borrowed')
                                <a href="{{ route('loans.return', $loan) }}"
                                   class="bg-green-600 text-white px-4 py-2 rounded-md font-medium hover:bg-green-700 transition duration-300 text-sm"
                                   onclick="return confirm('Apakah buku ini sudah dikembalikan?')">
                                    <i class="fas fa-undo mr-2"></i>Kembalikan
                                </a>
                                @endif
                                <a href="{{ route('loans.index') }}"
                                   class="bg-gray-600 text-white px-4 py-2 rounded-md font-medium hover:bg-gray-700 transition duration-300 text-sm">
                                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                                </a>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Borrower Information -->
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3">Informasi Peminjam</h4>
                                <div class="space-y-2">
                                    <div>
                                        <span class="text-sm text-gray-500">Nama:</span>
                                        <span class="text-sm font-medium text-gray-900 ml-2">{{ $loan->borrower_name }}</span>
                                    </div>
                                    @if($loan->borrower_email)
                                    <div>
                                        <span class="text-sm text-gray-500">Email:</span>
                                        <span class="text-sm font-medium text-gray-900 ml-2">{{ $loan->borrower_email }}</span>
                                    </div>
                                    @endif
                                    @if($loan->borrower_phone)
                                    <div>
                                        <span class="text-sm text-gray-500">Telepon:</span>
                                        <span class="text-sm font-medium text-gray-900 ml-2">{{ $loan->borrower_phone }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Loan Dates -->
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3">Tanggal Peminjaman</h4>
                                <div class="space-y-2">
                                    <div>
                                        <span class="text-sm text-gray-500">Tanggal Pinjam:</span>
                                        <span class="text-sm font-medium text-gray-900 ml-2">{{ $loan->loan_date->format('d F Y') }}</span>
                                    </div>
                                    <div>
                                        <span class="text-sm text-gray-500">Jatuh Tempo:</span>
                                        <span class="text-sm font-medium text-gray-900 ml-2">{{ $loan->due_date->format('d F Y') }}</span>
                                    </div>
                                    @if($loan->return_date)
                                    <div>
                                        <span class="text-sm text-gray-500">Tanggal Kembali:</span>
                                        <span class="text-sm font-medium text-gray-900 ml-2">{{ $loan->return_date->format('d F Y') }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="mt-6">
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-2">Status</h4>
                            @if($loan->status === 'borrowed')
                                @if($loan->due_date < now())
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>Terlambat
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-2"></i>Dipinjam
                                    </span>
                                @endif
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-2"></i>Dikembalikan
                                </span>
                            @endif
                        </div>

                        <!-- Notes -->
                        @if($loan->notes)
                        <div class="mt-6">
                            <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-2">Catatan</h4>
                            <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-md">{{ $loan->notes }}</p>
                        </div>
                        @endif

                        <!-- Timestamps -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <div class="text-xs text-gray-500">
                                Dibuat: {{ $loan->created_at->format('d F Y H:i') }}
                                @if($loan->updated_at != $loan->created_at)
                                    | Diupdate: {{ $loan->updated_at->format('d F Y H:i') }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
