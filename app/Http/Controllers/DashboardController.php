<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use App\Models\Loan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalAuthors = Author::count();
        $totalCategories = Category::count();
        $activeLoans = Loan::where('status', 'borrowed')->count();
        $overdueLoans = Loan::overdue()->get();

        $recentBooks = Book::with(['author', 'category'])->latest()->take(5)->get();
        $recentLoans = Loan::with('book')->latest()->take(5)->get();

        return view('dashboard', compact('totalBooks', 'totalAuthors', 'totalCategories', 'activeLoans', 'overdueLoans', 'recentBooks', 'recentLoans'));
    }
}
