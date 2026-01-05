<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use App\Models\Loan;
use Illuminate\Http\Request;

class RecycleBinController extends Controller
{
    public function index()
    {
        $deletedBooks = Book::onlyTrashed()->with('author')->get();
        $deletedAuthors = Author::onlyTrashed()->get();
        $deletedCategories = Category::onlyTrashed()->get();
        $deletedLoans = Loan::onlyTrashed()->with('book')->get();

        return view('admin.recycle-bin.index', compact(
            'deletedBooks',
            'deletedAuthors',
            'deletedCategories',
            'deletedLoans'
        ));
    }

    public function restore($type, $id)
    {
        $model = $this->getModel($type);

        if (!$model) {
            return redirect()->route('admin.recycle-bin.index')->with('error', 'Tipe tidak valid.');
        }

        $item = $model::withTrashed()->find($id);

        if (!$item) {
            return redirect()->route('admin.recycle-bin.index')->with('error', 'Item tidak ditemukan.');
        }

        $item->restore();

        return redirect()->route('admin.recycle-bin.index')->with('success', ucfirst($type) . ' berhasil dipulihkan.');
    }

    public function forceDelete($type, $id)
    {
        $model = $this->getModel($type);

        if (!$model) {
            return redirect()->route('admin.recycle-bin.index')->with('error', 'Tipe tidak valid.');
        }

        $item = $model::withTrashed()->find($id);

        if (!$item) {
            return redirect()->route('admin.recycle-bin.index')->with('error', 'Item tidak ditemukan.');
        }

        $item->forceDelete();

        return redirect()->route('admin.recycle-bin.index')->with('success', ucfirst($type) . ' berhasil dihapus permanen.');
    }

    private function getModel($type)
    {
        return match ($type) {
            'books' => Book::class,
            'authors' => Author::class,
            'categories' => Category::class,
            'loans' => Loan::class,
            default => null,
        };
    }
}
