# MeLibro - Core API Engine

Repositori ini merupakan sistem Backend (Core API) dari platform e-commerce buku teknis MeLibro yang dibangun dengan arsitektur *decoupled/headless*.

## 🚀 Tech Stack & Fitur Utama
- **Laravel 13** - RESTful API architecture dengan implementasi *Separation of Concerns*.
- **Laravel Sanctum** - Autentikasi token *stateless* ganda (User & Admin).
- **Midtrans Snap SDK** - Pemrosesan transaksi otomatis dan pembuatan *secure payment token*.
- **Automated Webhook Callback** - Sinkronisasi otomatis status pembayaran (`pending`, `paid`, `failed`) dan *automatic stock recovery* aman dari *hacker tampering* via Signature Key.

## 🛠️ Setup & Instalasi
1. Clone repository & `composer install`
2. Copy `.env.example` ke `.env` dan atur database serta `MIDTRANS_SERVER_KEY`
3. Run `php artisan migrate:fresh --seed` (Menyertakan 10 data buku populer Indonesia)
4. Run `php artisan serve`