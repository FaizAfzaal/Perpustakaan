@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    {{ __('Daftar Peminjaman') }}
</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- Header Actions -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Kelola Peminjaman Buku</h3>
                <p class="text-sm text-gray-600">Pantau semua aktivitas peminjaman dan pengembalian buku</p>
            </div>
            <div class="flex space-x-2">

                <!-- Tombol Pinjam Buku (Hanya User) -->
                @if(auth()->check() && !auth()->user()->isAdmin() && !auth()->user()->isStaff())
                <a href="{{ route('loans.create') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded-md font-medium hover:bg-green-700 transition duration-300 flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Pinjam Buku
                </a>
                @endif

                <!-- Export Excel -->
                @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isStaff()))
                <a href="{{ route('loans.export', 'xlsx') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-md font-medium hover:bg-blue-700 transition duration-300 flex items-center">
                    <i class="fas fa-file-excel mr-2"></i>
                    Export Excel
                </a>
                @endif

                <!-- Export CSV -->
                <a href="{{ route('loans.export', 'csv') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-md font-medium hover:bg-indigo-700 transition duration-300 flex items-center">
                    <i class="fas fa-file-csv mr-2"></i>
                    Export CSV
                </a>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="mb-6">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8">

                    <a href="{{ route('loans.index') }}"
                       class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm {{ request('status') === null ? 'border-blue-500 text-blue-600' : '' }}">
                        Semua ({{ $totalLoans }})
                    </a>

                    <a href="{{ route('loans.index', ['status' => 'borrowed']) }}"
                       class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm {{ request('status') === 'borrowed' ? 'border-yellow-500 text-yellow-600' : '' }}">
                        Dipinjam ({{ $borrowedLoans }})
                    </a>

                    <a href="{{ route('loans.index', ['status' => 'returned']) }}"
                       class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm {{ request('status') === 'returned' ? 'border-green-500 text-green-600' : '' }}">
                        Dikembalikan ({{ $returnedLoans }})
                    </a>

                    <a href="{{ route('loans.index', ['status' => 'overdue']) }}"
                       class="border-transparent text-gray-500 hover:text-gray-700 hover;border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm {{ request('status') === 'overdue' ? 'border-red-500 text-red-600' : '' }}">
                        Terlambat ({{ $overdueLoans }})
                    </a>

                </nav>
            </div>
        </div>

        <!-- Loans Table -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peminjam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Kembali</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">

                        @forelse($loans as $loan)
                        <tr class="hover:bg-gray-50">

                            <!-- BOOK + IMAGE -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">

                                        @if($loan->book && $loan->book->cover_image)
                                            <img class="h-10 w-10 rounded object-cover"
                                                 src="{{ asset('storage/' . $loan->book->cover_image) }}"
                                                 alt="{{ $loan->book->title }}">
                                        @else
                                            <div class="h-10 w-10 rounded bg-gray-200 flex items-center justify-center">
                                                <i class="fas fa-book text-gray-400"></i>
                                            </div>
                                        @endif

                                    </div>

                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $loan->book->title ?? 'Buku tidak ditemukan' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $loan->book->author->name ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- PEMINJAM -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $loan->borrower_name }}</div>
                                @if($loan->borrower_email)
                                    <div class="text-sm text-gray-500">{{ $loan->borrower_email }}</div>
                                @endif
                            </td>

                            <!-- TANGGAL PINJAM -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $loan->loan_date->format('d M Y') }}
                            </td>

                            <!-- TANGGAL KEMBALI -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $loan->return_date ? $loan->return_date->format('d M Y') : '-' }}

                                @if($loan->status === 'borrowed' && $loan->due_date < now())
                                    <div class="text-xs text-red-600 font-medium">
                                        Terlambat {{ $loan->loan_date->diffInDays(now()) }} hari
                                    </div>
                                @endif
                            </td>

                            <!-- STATUS -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($loan->status === 'borrowed')
                                    @if($loan->due_date < now())
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Terlambat
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Dipinjam
                                        </span>
                                    @endif
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Dikembalikan
                                    </span>
                                @endif
                            </td>

                            <!-- AKSI -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">

                                    <!-- Lihat -->
                                    <a href="{{ route('loans.show', $loan) }}"
                                       class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <!-- Tombol Kembalikan -->
                                    @if($loan->status === 'borrowed')
                                    <form action="{{ route('loans.return', $loan) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="text-green-600 hover:text-green-900"
                                                onclick="return confirm('Apakah buku ini sudah dikembalikan?')">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                    @endif

                                    <!-- Hapus -->
                                    <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus peminjaman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <i class="fas fa-book-reader text-6xl text-gray-300 mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada peminjaman</h3>
                                <p class="text-gray-600 mb-4">Belum ada aktivitas peminjaman buku</p>

                                <a href="{{ route('loans.create') }}"
                                   class="bg-green-600 text-white px-6 py-3 rounded-md font-medium hover:bg-green-700 transition duration-300">
                                    Mulai Pinjam Buku
                                </a>
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($loans->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $loans->links() }}
            </div>
            @endif
        </div>

    </div>
</div>
@endsection
