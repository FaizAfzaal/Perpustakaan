<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Recycle Bin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <p class="text-gray-600">
                            Item yang dihapus akan dipindahkan ke recycle bin. Anda dapat memulihkan atau menghapus permanen item dari sini.
                        </p>
                    </div>

                    <!-- Deleted Books -->
                    @if($deletedBooks->count() > 0)
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Buku yang Dihapus</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-2 border-b text-left">Judul</th>
                                        <th class="px-4 py-2 border-b text-left">ISBN</th>
                                        <th class="px-4 py-2 border-b text-left">Penulis</th>
                                        <th class="px-4 py-2 border-b text-left">Dihapus Pada</th>
                                        <th class="px-4 py-2 border-b text-left">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deletedBooks as $book)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 border-b">{{ $book->title }}</td>
                                        <td class="px-4 py-2 border-b">{{ $book->isbn }}</td>
                                        <td class="px-4 py-2 border-b">{{ $book->author->name ?? 'N/A' }}</td>
                                        <td class="px-4 py-2 border-b">{{ $book->deleted_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-2 border-b">
                                            <form method="POST" action="{{ route('admin.recycle-bin.restore', ['type' => 'books', 'id' => $book->id]) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded text-sm mr-2">
                                                    Pulihkan
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.recycle-bin.force-delete', ['type' => 'books', 'id' => $book->id]) }}" class="inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus permanen buku ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-sm">
                                                    Hapus Permanen
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Deleted Authors -->
                    @if($deletedAuthors->count() > 0)
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Penulis yang Dihapus</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-2 border-b text-left">Nama</th>
                                        <th class="px-4 py-2 border-b text-left">Kewarganegaraan</th>
                                        <th class="px-4 py-2 border-b text-left">Dihapus Pada</th>
                                        <th class="px-4 py-2 border-b text-left">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deletedAuthors as $author)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 border-b">{{ $author->name }}</td>
                                        <td class="px-4 py-2 border-b">{{ $author->nationality ?? 'N/A' }}</td>
                                        <td class="px-4 py-2 border-b">{{ $author->deleted_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-2 border-b">
                                            <form method="POST" action="{{ route('admin.recycle-bin.restore', ['type' => 'authors', 'id' => $author->id]) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded text-sm mr-2">
                                                    Pulihkan
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.recycle-bin.force-delete', ['type' => 'authors', 'id' => $author->id]) }}" class="inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus permanen penulis ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-sm">
                                                    Hapus Permanen
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Deleted Categories -->
                    @if($deletedCategories->count() > 0)
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Kategori yang Dihapus</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-2 border-b text-left">Nama</th>
                                        <th class="px-4 py-2 border-b text-left">Deskripsi</th>
                                        <th class="px-4 py-2 border-b text-left">Dihapus Pada</th>
                                        <th class="px-4 py-2 border-b text-left">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deletedCategories as $category)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 border-b">{{ $category->name }}</td>
                                        <td class="px-4 py-2 border-b">{{ $category->description ?? 'N/A' }}</td>
                                        <td class="px-4 py-2 border-b">{{ $category->deleted_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-2 border-b">
                                            <form method="POST" action="{{ route('admin.recycle-bin.restore', ['type' => 'categories', 'id' => $category->id]) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded text-sm mr-2">
                                                    Pulihkan
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.recycle-bin.force-delete', ['type' => 'categories', 'id' => $category->id]) }}" class="inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus permanen kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-sm">
                                                    Hapus Permanen
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Deleted Loans -->
                    @if($deletedLoans->count() > 0)
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Peminjaman yang Dihapus</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-2 border-b text-left">Buku</th>
                                        <th class="px-4 py-2 border-b text-left">Peminjam</th>
                                        <th class="px-4 py-2 border-b text-left">Tanggal Pinjam</th>
                                        <th class="px-4 py-2 border-b text-left">Dihapus Pada</th>
                                        <th class="px-4 py-2 border-b text-left">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deletedLoans as $loan)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 border-b">{{ $loan->book->title ?? 'N/A' }}</td>
                                        <td class="px-4 py-2 border-b">{{ $loan->borrower_name }}</td>
                                        <td class="px-4 py-2 border-b">{{ $loan->loan_date->format('d/m/Y') }}</td>
                                        <td class="px-4 py-2 border-b">{{ $loan->deleted_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-2 border-b">
                                            <form method="POST" action="{{ route('admin.recycle-bin.restore', ['type' => 'loans', 'id' => $loan->id]) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded text-sm mr-2">
                                                    Pulihkan
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.recycle-bin.force-delete', ['type' => 'loans', 'id' => $loan->id]) }}" class="inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus permanen peminjaman ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-sm">
                                                    Hapus Permanen
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    @if($deletedBooks->isEmpty() && $deletedAuthors->isEmpty() && $deletedCategories->isEmpty() && $deletedLoans->isEmpty())
                    <div class="text-center py-8">
                        <p class="text-gray-500">Recycle bin kosong. Tidak ada item yang dihapus.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
