<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'category_name');

        $books = [
            // Novel
            [
                'category' => 'Novel',
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Lentera Dipantara',
                'publication_year' => 2005,
                'isbn' => '9789799731234',
                'total_stock' => 5,
                'available_stock' => 5,
            ],
            [
                'category' => 'Novel',
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'publication_year' => 2005,
                'isbn' => '9789793062792',
                'total_stock' => 4,
                'available_stock' => 4,
            ],
            [
                'category' => 'Novel',
                'title' => 'Cantik Itu Luka',
                'author' => 'Eka Kurniawan',
                'publisher' => 'Gramedia Pustaka Utama',
                'publication_year' => 2015,
                'isbn' => '9786020312583',
                'total_stock' => 3,
                'available_stock' => 3,
            ],
            // Teknologi
            [
                'category' => 'Teknologi',
                'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'author' => 'Robert C. Martin',
                'publisher' => 'Prentice Hall',
                'publication_year' => 2008,
                'isbn' => '9780132350884',
                'total_stock' => 6,
                'available_stock' => 6,
            ],
            [
                'category' => 'Teknologi',
                'title' => 'Designing Data-Intensive Applications',
                'author' => 'Martin Kleppmann',
                'publisher' => "O'Reilly Media",
                'publication_year' => 2017,
                'isbn' => '9781449373320',
                'total_stock' => 4,
                'available_stock' => 4,
            ],
            [
                'category' => 'Teknologi',
                'title' => 'The Pragmatic Programmer: Your Journey to Mastery',
                'author' => 'David Thomas, Andrew Hunt',
                'publisher' => 'Addison-Wesley Professional',
                'publication_year' => 2019,
                'isbn' => '9780135957059',
                'total_stock' => 5,
                'available_stock' => 5,
            ],
            [
                'category' => 'Teknologi',
                'title' => 'Introduction to Algorithms',
                'author' => 'Thomas H. Cormen, Charles E. Leiserson',
                'publisher' => 'The MIT Press',
                'publication_year' => 2009,
                'isbn' => '9780262033848',
                'total_stock' => 3,
                'available_stock' => 3,
            ],
            // Sains
            [
                'category' => 'Sains',
                'title' => 'Cosmos',
                'author' => 'Carl Sagan',
                'publisher' => 'Ballantine Books',
                'publication_year' => 2013,
                'isbn' => '9780345539434',
                'total_stock' => 4,
                'available_stock' => 4,
            ],
            [
                'category' => 'Sains',
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'publisher' => 'Bantam Books',
                'publication_year' => 1998,
                'isbn' => '9780553380163',
                'total_stock' => 5,
                'available_stock' => 5,
            ],
            [
                'category' => 'Sains',
                'title' => 'The Selfish Gene',
                'author' => 'Richard Dawkins',
                'publisher' => 'Oxford University Press',
                'publication_year' => 2006,
                'isbn' => '9780199291151',
                'total_stock' => 3,
                'available_stock' => 3,
            ],
            // Pendidikan
            [
                'category' => 'Pendidikan',
                'title' => 'Pendidikan Kaum Tertindas',
                'author' => 'Paulo Freire',
                'publisher' => 'LP3ES',
                'publication_year' => 2008,
                'isbn' => '9789798391804',
                'total_stock' => 4,
                'available_stock' => 4,
            ],
            [
                'category' => 'Pendidikan',
                'title' => 'Sekolahnya Manusia: Melejitkan Potensi Semua Anak',
                'author' => 'Munif Chatib',
                'publisher' => 'Kaifa Publishing',
                'publication_year' => 2012,
                'isbn' => '9786027870987',
                'total_stock' => 5,
                'available_stock' => 5,
            ],
            [
                'category' => 'Pendidikan',
                'title' => 'Menjadi Guru Penggerak Praktik Baik',
                'author' => 'Satria Dharma',
                'publisher' => 'Erlangga',
                'publication_year' => 2019,
                'isbn' => '9786022419822',
                'total_stock' => 3,
                'available_stock' => 3,
            ],
            // Sejarah
            [
                'category' => 'Sejarah',
                'title' => 'Sapiens: Riwayat Singkat Umat Manusia',
                'author' => 'Yuval Noah Harari',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'publication_year' => 2017,
                'isbn' => '9786024244163',
                'total_stock' => 6,
                'available_stock' => 6,
            ],
            [
                'category' => 'Sejarah',
                'title' => 'Nusantara: Sejarah Indonesia',
                'author' => 'Bernard H.M. Vlekke',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'publication_year' => 2008,
                'isbn' => '9789799101235',
                'total_stock' => 4,
                'available_stock' => 4,
            ],
            [
                'category' => 'Sejarah',
                'title' => 'Guns, Germs, and Steel',
                'author' => 'Jared Diamond',
                'publisher' => 'W. W. Norton & Company',
                'publication_year' => 2005,
                'isbn' => '9780393061314',
                'total_stock' => 4,
                'available_stock' => 4,
            ],
            // Bisnis
            [
                'category' => 'Bisnis',
                'title' => 'The Lean Startup',
                'author' => 'Eric Ries',
                'publisher' => 'Crown Business',
                'publication_year' => 2011,
                'isbn' => '9780307887894',
                'total_stock' => 5,
                'available_stock' => 5,
            ],
            [
                'category' => 'Bisnis',
                'title' => 'Zero to One: Notes on Startups, or How to Build the Future',
                'author' => 'Peter Thiel, Blake Masters',
                'publisher' => 'Crown Business',
                'publication_year' => 2014,
                'isbn' => '9780804139298',
                'total_stock' => 5,
                'available_stock' => 5,
            ],
            [
                'category' => 'Bisnis',
                'title' => "Good to Great: Why Some Companies Make the Leap... and Others Don't",
                'author' => 'Jim Collins',
                'publisher' => 'HarperBusiness',
                'publication_year' => 2001,
                'isbn' => '9780066620992',
                'total_stock' => 4,
                'available_stock' => 4,
            ],
            [
                'category' => 'Bisnis',
                'title' => 'Atomic Habits: Perubahan Kecil yang Memberikan Hasil Luar Biasa',
                'author' => 'James Clear',
                'publisher' => 'Gramedia Pustaka Utama',
                'publication_year' => 2019,
                'isbn' => '9786020633176',
                'total_stock' => 7,
                'available_stock' => 7,
            ],
        ];

        foreach ($books as $book) {
            $categoryId = $categories[$book['category']] ?? null;
            if (! $categoryId) {
                continue;
            }

            Book::firstOrCreate(
                ['isbn' => $book['isbn']],
                [
                    'category_id' => $categoryId,
                    'title' => $book['title'],
                    'author' => $book['author'],
                    'publisher' => $book['publisher'],
                    'publication_year' => $book['publication_year'],
                    'total_stock' => $book['total_stock'],
                    'available_stock' => $book['available_stock'],
                ]
            );
        }
    }
}
