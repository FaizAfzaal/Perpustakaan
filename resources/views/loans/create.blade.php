@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    {{ __('Pinjam Buku') }}
</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <form action="{{ route('loans.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Book Selection -->
                        <div class="md:col-span-2">
                            <label for="book_id" class="block text-sm font-medium text-gray-700">Pilih Buku</label>
                            <select name="book_id" id="book_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('book_id') border-red-500 @enderror"
                                    required>
                                <option value="">Pilih buku yang ingin dipinjam</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                        {{ $book->title }} - {{ $book->author->name }} ({{ $book->category->name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('book_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Borrower Name -->
                        <div>
                            <label for="borrower_name" class="block text-sm font-medium text-gray-700">Nama Peminjam</label>
                            <input type="text" name="borrower_name" id="borrower_name" value="{{ old('borrower_name') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('borrower_name') border-red-500 @enderror"
                                   placeholder="Masukkan nama lengkap peminjam"
                                   required>
                            @error('borrower_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Borrower Email -->
                        <div>
                            <label for="borrower_email" class="block text-sm font-medium text-gray-700">Email Peminjam</label>
                            <input type="email" name="borrower_email" id="borrower_email" value="{{ old('borrower_email') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('borrower_email') border-red-500 @enderror"
                                   placeholder="Masukkan email peminjam">
                            @error('borrower_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Borrower Phone -->
                        <div>
                            <label for="borrower_phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                            <input type="tel" name="borrower_phone" id="borrower_phone" value="{{ old('borrower_phone') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('borrower_phone') border-red-500 @enderror"
                                   placeholder="Masukkan nomor telepon">
                            @error('borrower_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Loan Date -->
                        <div>
                            <label for="loan_date" class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                            <input type="date" name="loan_date" id="loan_date" value="{{ old('loan_date', date('Y-m-d')) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('loan_date') border-red-500 @enderror"
                                   required>
                            @error('loan_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Due Date -->
                        <div>
                            <label for="due_date" class="block text-sm font-medium text-gray-700">Tanggal Jatuh Tempo</label>
                            <input type="date" name="due_date" id="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('due_date') border-red-500 @enderror"
                                   required>
                            @error('due_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('notes') border-red-500 @enderror"
                                      placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="mt-8 flex justify-end space-x-3">
                        <a href="{{ route('loans.index') }}"
                           class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md font-medium hover:bg-gray-400 transition duration-300">
                            Batal
                        </a>
                        <button type="submit"
                                class="bg-green-600 text-white px-6 py-2 rounded-md font-medium hover:bg-green-700 transition duration-300">
                            <i class="fas fa-hand-paper mr-2"></i>Pinjam Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-set due date to 7 days from loan date
    const loanDateInput = document.getElementById('loan_date');
    const dueDateInput = document.getElementById('due_date');

    loanDateInput.addEventListener('change', function() {
        const loanDate = new Date(this.value);
        const dueDate = new Date(loanDate);
        dueDate.setDate(loanDate.getDate() + 7);
        dueDateInput.value = dueDate.toISOString().split('T')[0];
    });
});
</script>
@endsection
