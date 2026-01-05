<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Author;
use App\Models\Category;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpustakaan.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create staff user
        User::create([
            'name' => 'Staff Perpustakaan',
            'email' => 'staff@perpustakaan.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        // Create regular user
        User::create([
            'name' => 'User Perpustakaan',
            'email' => 'user@perpustakaan.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // Create categories
        $categories = [
            ['name' => 'Fiksi', 'description' => 'Buku-buku cerita fiksi dan novel'],
            ['name' => 'Non-Fiksi', 'description' => 'Buku-buku non-fiksi dan pendidikan'],
            ['name' => 'Teknologi', 'description' => 'Buku-buku tentang teknologi dan programming'],
            ['name' => 'Sejarah', 'description' => 'Buku-buku tentang sejarah dan peradaban'],
            ['name' => 'Sains', 'description' => 'Buku-buku tentang ilmu pengetahuan alam'],
            ['name' => 'Bisnis', 'description' => 'Buku-buku tentang bisnis dan entrepreneurship'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create authors
        $authors = [
            ['name' => 'Andrea Hirata', 'bio' => 'Penulis novel Laskar Pelangi'],
            ['name' => 'Tere Liye', 'bio' => 'Penulis novel anak dan remaja'],
            ['name' => 'Pramoedya Ananta Toer', 'bio' => 'Sastrawan Indonesia terkemuka'],
            ['name' => 'Habiburrahman El Shirazy', 'bio' => 'Penulis novel religi'],
            ['name' => 'Ahmad Fuadi', 'bio' => 'Penulis novel Negeri 5 Menara'],
            ['name' => 'Dewi Lestari', 'bio' => 'Penulis novel Supernova'],
            ['name' => 'Eka Kurniawan', 'bio' => 'Penulis novel Cantik Itu Luka'],
            ['name' => 'Leila S. Chudori', 'bio' => 'Penulis novel Pulang'],
            ['name' => 'Intan Paramaditha', 'bio' => 'Penulis novel Filosofi Kopi'],
            ['name' => 'Raditya Dika', 'bio' => 'Penulis komedi dan humor'],
        ];

        foreach ($authors as $author) {
            Author::create($author);
        }

        // Create books
        $books = [
            [
                'title' => 'Laskar Pelangi',
                'author_id' => 1,
                'category_id' => 1,
                'isbn' => '9789791227787',
                'description' => 'Novel tentang perjuangan anak-anak di Belitung untuk mendapatkan pendidikan',
                'stock_quantity' => 5,
                'published_year' => 2005,
                'cover_image' => 'images/books/laskar-pelangi.jpg',
            ],
            [
                'title' => 'Negeri 5 Menara',
                'author_id' => 5,
                'category_id' => 1,
                'isbn' => '9789792239431',
                'description' => 'Novel tentang perjalanan hidup Alif di Pondok Modern Darussalam Gontor',
                'stock_quantity' => 3,
                'published_year' => 2009,
                'cover_image' => 'images/books/negeri-5-menara.jpg',
            ],
            [
                'title' => 'Bumi Manusia',
                'author_id' => 3,
                'category_id' => 1,
                'isbn' => '9789799731234',
                'description' => 'Novel tetralogi Buru karya Pramoedya Ananta Toer',
                'stock_quantity' => 2,
                'published_year' => 1980,
                'cover_image' => 'images/books/bumi-manusia.jpg',
            ],
            [
                'title' => 'Supernova',
                'author_id' => 6,
                'category_id' => 1,
                'isbn' => '9789793062796',
                'description' => 'Novel tentang petualangan dan pencarian jati diri',
                'stock_quantity' => 4,
                'published_year' => 2001,
                'cover_image' => 'images/books/supernova.jpg',
            ],
            [
                'title' => 'Cantik Itu Luka',
                'author_id' => 7,
                'category_id' => 1,
                'isbn' => '9786020324789',
                'description' => 'Novel yang mengisahkan tentang kehidupan seorang wanita cantik',
                'stock_quantity' => 3,
                'published_year' => 2002,
                'cover_image' => 'images/books/cantik-itu-luka.jpg',
            ],
            [
                'title' => 'Pulang',
                'author_id' => 8,
                'category_id' => 1,
                'isbn' => '9786022911998',
                'description' => 'Novel tentang diaspora Indonesia di Belanda',
                'stock_quantity' => 2,
                'published_year' => 2012,
                'cover_image' => 'images/books/pulang.jpg',
            ],
            [
                'title' => 'Filosofi Kopi',
                'author_id' => 9,
                'category_id' => 2,
                'isbn' => '9786027870738',
                'description' => 'Novel tentang filsafat hidup melalui dunia kopi',
                'stock_quantity' => 4,
                'published_year' => 2015,
                'cover_image' => 'images/books/filosofi-kopi.jpg',
            ],
            [
                'title' => 'Kambing Jantan',
                'author_id' => 10,
                'category_id' => 2,
                'isbn' => '9786027870127',
                'description' => 'Kumpulan cerita humor Raditya Dika',
                'stock_quantity' => 6,
                'published_year' => 2005,
                'cover_image' => 'images/books/kambing-jantan.jpg',
            ],
            [
                'title' => 'Belajar Laravel untuk Pemula',
                'author_id' => 1,
                'category_id' => 3,
                'isbn' => '9786231234567',
                'description' => 'Panduan lengkap belajar framework Laravel',
                'stock_quantity' => 8,
                'published_year' => 2023,
                'cover_image' => 'images/books/belajar-laravel.jpg',
            ],
            [
                'title' => 'Sejarah Indonesia Modern',
                'author_id' => 3,
                'category_id' => 4,
                'isbn' => '9789799735678',
                'description' => 'Buku tentang sejarah Indonesia pasca kemerdekaan',
                'stock_quantity' => 3,
                'published_year' => 1990,
                'cover_image' => 'images/books/sejarah-indonesia.jpg',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        // Create sample loans
        $loans = [
            [
                'book_id' => 1,
                'borrower_name' => 'Ahmad Rahman',
                'borrower_email' => 'ahmad.rahman@email.com',
                'loan_date' => Carbon::now()->subDays(10),
                'due_date' => Carbon::now()->subDays(3),
                'return_date' => Carbon::now()->subDays(1),
                'status' => 'returned',
            ],
            [
                'book_id' => 2,
                'borrower_name' => 'Siti Nurhaliza',
                'borrower_email' => 'siti.nurhaliza@email.com',
                'loan_date' => Carbon::now()->subDays(5),
                'due_date' => Carbon::now()->addDays(2),
                'status' => 'borrowed',
            ],
            [
                'book_id' => 3,
                'borrower_name' => 'Budi Santoso',
                'borrower_email' => 'budi.santoso@email.com',
                'loan_date' => Carbon::now()->subDays(15),
                'due_date' => Carbon::now()->subDays(8),
                'status' => 'borrowed',
            ],
            [
                'book_id' => 4,
                'borrower_name' => 'Maya Sari',
                'borrower_email' => 'maya.sari@email.com',
                'loan_date' => Carbon::now()->subDays(7),
                'due_date' => Carbon::now()->addDays(7),
                'status' => 'borrowed',
            ],
            [
                'book_id' => 5,
                'borrower_name' => 'Rizki Pratama',
                'borrower_email' => 'rizki.pratama@email.com',
                'loan_date' => Carbon::now()->subDays(3),
                'due_date' => Carbon::now()->addDays(4),
                'status' => 'borrowed',
            ],
        ];

        foreach ($loans as $loan) {
            Loan::create($loan);
        }
    }
}
