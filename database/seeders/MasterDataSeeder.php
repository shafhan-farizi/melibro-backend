<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. SEED DATA CATEGORIES
        $categories = [
            [
                'name' => 'Self Development',
                'description' => 'Buku panduan pengembangan diri, pembentukan kebiasaan positif, dan peningkatan produktivitas mental.'
            ],
            [
                'name' => 'Sastra & Fiksi',
                'description' => 'Karya sastra fiksi, novel sejarah, dan narasi mendalam yang kaya akan nilai budaya dan humanisme.'
            ],
            [
                'name' => 'Bisnis & Keuangan',
                'description' => 'Strategi manajemen, literasi finansial, dan panduan membangun ekosistem bisnis berskala global.'
            ]
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $createdCat = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description']
            ]);
            $categoryIds[$cat['name']] = $createdCat->id;
        }

        // 2. SEED DATA AUTHORS
        $authors = [
            [
                'name' => 'James Clear',
                'bio' => 'Penulis dan pakar kebiasaan asal Amerika Serikat yang berfokus pada kebiasaan, pembuatan keputusan, dan perbaikan berkelanjutan.',
                'image' => 'james-clear.jpg'
            ],
            [
                'name' => 'Tere Liye',
                'bio' => 'Salah satu penulis novel paling produktif di Indonesia, dikenal dengan karya-karyanya yang menyentuh berbagai genre dari sosial hingga aksi.',
                'image' => 'tere-liye.jpeg'
            ],
            [
                'name' => 'Pramoedya Ananta Toer',
                'bio' => 'Sastrawan besar Indonesia yang telah menghasilkan puluhan karya sastra berbobot, berkali-kali menjadi kandidat Nobel Sastra.',
                'image' => 'pramoedya.jpg'
            ],
            [
                'name' => 'Morgan Housel',
                'bio' => 'Mantan jurnalis Wall Street Journal dan mitra di The Collaborative Fund, pakar dalam psikologi perilaku keuangan.',
                'image' => 'morgan-housel.avif'
            ],
            [
                'name' => 'Leila S. Chudori',
                'bio' => 'Sastrawan dan jurnalis senior Indonesia, pemenang Penghargaan Khatulistiwa Literary Award melalui karya fiksi sejarahnya yang kuat.',
                'image' => 'leila-chudori.jpg'
            ],
            [
                'name' => 'Dee Lestari',
                'bio' => 'Penulis dan penyanyi-pencipta lagu asal Indonesia yang mendobrak dunia literasi fiksi melalui seri populer Supernova dan Filosofi Kopi.',
                'image' => 'dee-lestari.jpeg'
            ]
        ];

        $authorIds = [];
        foreach ($authors as $auth) {
            $createdAuth = Author::create([
                'name' => $auth['name'],
                'slug' => Str::slug($auth['name']),
                'bio' => $auth['bio'],
                'image' => $auth['image']
            ]);
            $authorIds[$auth['name']] = $createdAuth->id;
        }

        // 3. SEED DATA BOOKS (10 Buku Terkenal di Indonesia)
        $books = [
            [
                'category' => 'Self Development',
                'author' => 'James Clear',
                'title' => 'Atomic Habits',
                'price' => 108000,
                'stock' => 25,
                'description' => 'Buku terlaris versi New York Times yang menjelaskan cara mengubah hidup melalui perubahan-perubahan kecil seukuran atom yang dilakukan secara konsisten.',
                'image' => 'atomic-habits.jpg'
            ],
            [
                'category' => 'Sastra & Fiksi',
                'author' => 'Tere Liye',
                'title' => 'Pulang',
                'price' => 89000,
                'stock' => 14,
                'description' => 'Sebuah novel tentang perjalanan pulang meredam rindu, mengenai definisi sejati dari kesuksesan, petualangan ekonomi shadow economy yang menegangkan.',
                'image' => 'pulang.jpeg'
            ],
            [
                'category' => 'Sastra & Fiksi',
                'author' => 'Tere Liye',
                'title' => 'Pergi',
                'price' => 89000,
                'stock' => 19,
                'description' => 'Sekuel dari novel Pulang, mengisahkan kelanjutan kisah Bujang dalam menuntaskan misi masa lalu dan menemukan arah tujuan hidupnya yang baru.',
                'image' => 'pergi.avif'
            ],
            [
                'category' => 'Sastra & Fiksi',
                'author' => 'Pramoedya Ananta Toer',
                'title' => 'Bumi Manusia',
                'price' => 135000,
                'stock' => 10,
                'description' => 'Karya monumental yang ditulis Pramoedya di Pulau Buru. Mengisahkan perjuangan pemuda pribumi bernama Minke di era kolonialisme awal abad ke-20.',
                'image' => 'bumi-manusia.jpg'
            ],
            [
                'category' => 'Bisnis & Keuangan',
                'author' => 'Morgan Housel',
                'title' => 'The Psychology of Money',
                'price' => 95000,
                'stock' => 30,
                'description' => 'Buku finansial populer yang membahas bahwa mengelola uang tidak melulu soal rumus matematika, melainkan sangat erat kaitannya dengan psikologi dan perilaku manusia.',
                'image' => 'psychology-of-money.jpg'
            ],
            [
                'category' => 'Sastra & Fiksi',
                'author' => 'Leila S. Chudori',
                'title' => 'Laut Bercerita',
                'price' => 115000,
                'stock' => 12,
                'description' => 'Novel fiksi sejarah luar biasa yang menceritakan penderitaan dan keteguhan para aktivis mahasiswa yang dihilangkan secara paksa pada era reformasi 1998.',
                'image' => 'laut-bercerita.jpg'
            ],
            [
                'category' => 'Sastra & Fiksi',
                'author' => 'Leila S. Chudori',
                'title' => 'Pulang (Leila Chudori)',
                'price' => 110000,
                'stock' => 8,
                'description' => 'Mengangkat kisah para eksil politik Indonesia di Paris yang kehilangan kewarganegaraan pasca peristiwa pergolakan politik tahun 1965.',
                'image' => 'pulang-leila.jpg'
            ],
            [
                'category' => 'Sastra & Fiksi',
                'author' => 'Dee Lestari',
                'title' => 'Filosofi Kopi',
                'price' => 78000,
                'stock' => 15,
                'description' => 'Kumpulan prosa dan cerita pendek yang mengeksplorasi makna hidup, cinta, dan pencarian jati diri lewat analogi racikan secangkir kopi terbaik.',
                'image' => 'filosofi-kopi.jpg'
            ],
            [
                'category' => 'Self Development',
                'author' => 'Dee Lestari',
                'title' => 'Rantai Tak Putus',
                'price' => 98000,
                'stock' => 7,
                'description' => 'Sebuah potret dokumentasi naratif mengenai jalinan UMKM di Indonesia dalam bertahan dan membangun ekosistem ekonomi mandiri.',
                'image' => 'rantai-tak-putus.jpg'
            ],
            [
                'category' => 'Sastra & Fiksi',
                'author' => 'Pramoedya Ananta Toer',
                'title' => 'Anak Semua Bangsa',
                'price' => 125000,
                'stock' => 11,
                'description' => 'Buku kedua dari Tetralogi Buru yang memperdalam kesadaran nasionalisme Minke saat mulai melihat langsung penderitaan rakyat kecil di pedesaan.',
                'image' => 'anak-semua-bangsa.jpg'
            ]
        ];

        foreach ($books as $book) {
            Book::create([
                'category_id' => $categoryIds[$book['category']],
                'author_id' => $authorIds[$book['author']],
                'title' => $book['title'],
                'price' => $book['price'],
                'stock' => $book['stock'],
                'description' => $book['description'],
                'image' => $book['image']
            ]);
        }
    }
}