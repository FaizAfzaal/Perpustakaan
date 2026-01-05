<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\LoansExport;
use Maatwebsite\Excel\Facades\Excel;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Loan::with('book.author');

        // Filter by status if provided
        if (request('status')) {
            if (request('status') === 'overdue') {
                $query->where('status', 'borrowed')->where('due_date', '<', now());
            } else {
                $query->where('status', request('status'));
            }
        }

        $loans = $query->paginate(15);

        // Get counts for filter tabs
        $totalLoans = Loan::count();
        $borrowedLoans = Loan::where('status', 'borrowed')->count();
        $returnedLoans = Loan::where('status', 'returned')->count();
        $overdueLoans = Loan::where('status', 'borrowed')->where('due_date', '<', now())->count();

        return view('loans.index', compact('loans', 'totalLoans', 'borrowedLoans', 'returnedLoans', 'overdueLoans'));
    }

    /**
     * Export loans to Excel or CSV
     */
    public function export($format = 'xlsx')
    {
        $filename = 'daftar_peminjaman_' . now()->format('Y-m-d_H-i-s') . '.' . $format;

        // Validasi format
        if (!in_array($format, ['xlsx', 'csv'])) {
            abort(400, 'Format file tidak didukung. Gunakan .xlsx atau .csv');
        }

        // Tentukan jenis export
        $exportType = $format === 'csv'
            ? \Maatwebsite\Excel\Excel::CSV
            : \Maatwebsite\Excel\Excel::XLSX;

        return Excel::download(new LoansExport, $filename, $exportType);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $books = Book::where('stock_quantity', '>', 0)->with(['author', 'category'])->get();
        return view('loans.create', compact('books'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_email' => 'required|email|max:255',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after:loan_date',
        ]);

        $book = Book::findOrFail($request->book_id);

        if (!$book->isAvailable()) {
            return redirect()->back()->with('error', 'Buku tidak tersedia untuk dipinjam.')->withInput();
        }

        Loan::create([
            'book_id' => $request->book_id,
            'borrower_name' => $request->borrower_name,
            'borrower_email' => $request->borrower_email,
            'loan_date' => $request->loan_date,
            'due_date' => $request->due_date,
            'status' => 'borrowed',
        ]);

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Loan $loan)
    {
        $loan->load('book.author');
        return view('loans.show', compact('loan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Loan $loan)
    {
        $books = Book::with(['author', 'category'])->get();
        return view('loans.edit', compact('loan', 'books'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_email' => 'required|email|max:255',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after:loan_date',
            'return_date' => 'nullable|date|after_or_equal:loan_date',
            'status' => 'required|in:borrowed,returned',
        ]);

        $loan->update($request->all());

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        $loan->delete();

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dihapus.');
    }

    /**
     * Mark loan as returned
     */
    public function returnBook(Loan $loan)
    {
        if ($loan->status === 'returned') {
            return redirect()->back()->with('error', 'Buku sudah dikembalikan.');
        }

        $loan->update([
            'return_date' => now(),
            'status' => 'returned',
        ]);

        return redirect()->route('loans.index')->with('success', 'Buku berhasil dikembalikan.');
    }
}
