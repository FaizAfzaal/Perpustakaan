@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    {{ __('Edit Peminjaman') }}
</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <form action="{{ route('loans.update', $loan) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="book_id" class="block text-sm font-medium text-gray-700">Buku</label>
                            <select name="book_id" id="book_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-50 @error('book_id') border-red-500 @enderror"
                                    disabled>
                                <option value="{{ $loan->book->id }}" selected>
                                    {{ $loan->book->title }} - {{ $loan->book->author->name }} ({{ $loan->book->category->name }})
                                </option>
                            </select>
                            <input type="hidden" name="book_id" value="{{ $loan->book->id }}">
                            <p class="mt-1 text-sm text-gray-500">Buku tidak dapat diubah setelah peminjaman dibuat</p>
                            @error('book_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="borrower_name" class="block text-sm font-medium text-gray-700">Nama Peminjam</label>
                            <input type="text" name="borrower_name" id="borrower_name" value="{{ old('borrower_name', $loan->borrower_name) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('borrower_name') border-red-500 @enderror"
                                   required>
                            @error('borrower_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="borrower_email" class="block text-sm font-medium text-gray-700">Email Peminjam</label>
                            <input type="email" name="borrower_email" id="borrower_email" value="{{ old('borrower_email', $loan->borrower_email) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('borrower_email') border-red-500 @enderror">
                            @error('borrower_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="borrower_phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                            <input type="tel" name="borrower_phone" id="borrower_phone" value="{{ old('borrower_phone', $loan->borrower_phone) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('borrower_phone') border-red-500 @enderror">
                            @error('borrower_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="loan_date" class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                            <input type="date" name="loan_date" id="loan_date" value="{{ old('loan_date', $loan->loan_date->format('Y-m-d')) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('loan_date') border-red-500 @enderror"
                                   required>
                            @error('loan_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Due Date -->
                        <div>
                            <label for="due_date" class="block text-sm font-medium text-gray-700">Tanggal Jatuh Tempo</label>
                            <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $loan->due_date->format('Y-m-d')) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('due_date') border-red-500 @enderror"
                                   required>
                            @error('due_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status (Only for returned loans) -->
                        @if($loan->status === 'returned')
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" id="status"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror">
                                <option value="returned" {{ old('status', $loan->status) === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                                <option value="borrowed" {{ old('status', $loan->status) === 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Return Date (Only shown if returned) -->
                        <div id="return_date_container" style="{{ $loan->status === 'returned' ? '' : 'display: none;' }}">
                            <label for="return_date" class="block text-sm font-medium text-gray-700">Tanggal Kembali</label>
                            <input type="date" name="return_date" id="return_date" value="{{ old('return_date', $loan->return_date ? $loan->return_date->format('Y-m-d') : '') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('return_date') border-red-500 @enderror">
                            @error('return_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        @endif

                        <!-- Notes -->
                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('notes') border-red-500 @enderror">{{ old('notes', $loan->notes) }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="mt-8 flex justify-end space-x-3">
                        <a href="{{ route('loans.show', $loan) }}"
                           class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md font-medium hover:bg-gray-400 transition duration-300">
                            Batal
                        </a>
                        <button type="submit"
                                class="bg-blue-600 text-white px-6 py-2 rounded-md font-medium hover:bg-blue-700 transition duration-300">
                            Update Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const returnDateContainer = document.getElementById('return_date_container');
    const returnDateInput = document.getElementById('return_date');

    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            if (this.value === 'returned') {
                returnDateContainer.style.display = 'block';
                if (!returnDateInput.value) {
                    returnDateInput.value = new Date().toISOString().split('T')[0];
                }
            } else {
                returnDateContainer.style.display = 'none';
                returnDateInput.value = '';
            }
        });
    }
});
</script>
@endsection
