<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // PELANGGAN
            [
                'code' => 'PEL-01',
                'title' => 'Katalog Produk',
                'category' => 'Pelanggan',
                'description' => 'Pelanggan dapat melihat daftar produk yang tersedia di toko Sprylo.',
                'content' => 'Fitur ini membantu pelanggan menemukan dan melihat informasi produk.',
            ],
            [
                'code' => 'PEL-02',
                'title' => 'Keranjang Belanja',
                'category' => 'Pelanggan',
                'description' => 'Pelanggan dapat menambahkan produk ke keranjang belanja.',
                'content' => 'Keranjang digunakan untuk mengelola produk sebelum melakukan checkout.',
            ],
            [
                'code' => 'PEL-03',
                'title' => 'Checkout dan Pemesanan',
                'category' => 'Pelanggan',
                'description' => 'Pelanggan dapat melakukan pemesanan produk melalui proses checkout.',
                'content' => 'Informasi pesanan dan data pengiriman diisi pada proses checkout.',
            ],
            [
                'code' => 'PEL-04',
                'title' => 'Pelacakan Pesanan',
                'category' => 'Pelanggan',
                'description' => 'Pelanggan dapat melihat perkembangan status pesanan.',
                'content' => 'Informasi pelacakan membantu pelanggan mengetahui proses pengiriman.',
            ],
            [
                'code' => 'PEL-05',
                'title' => 'Ulasan dan Retur',
                'category' => 'Pelanggan',
                'description' => 'Pelanggan dapat menggunakan fitur ulasan produk dan pengajuan retur sesuai ketentuan.',
                'content' => 'Fitur ulasan dan retur mendukung layanan setelah pembelian.',
            ],

            // ADMIN
            [
                'code' => 'ADM-01',
                'title' => 'Dashboard Admin',
                'category' => 'Admin',
                'description' => 'Admin dapat melihat informasi dan ringkasan aktivitas toko.',
                'content' => 'Dashboard menjadi halaman utama untuk memantau pengelolaan toko.',
            ],
            [
                'code' => 'ADM-02',
                'title' => 'Manajemen Produk',
                'category' => 'Admin',
                'description' => 'Admin dapat menambah, melihat, mengubah, dan menghapus data produk.',
                'content' => 'Pengelolaan produk meliputi informasi produk dan ketersediaannya.',
            ],
            [
                'code' => 'ADM-03',
                'title' => 'Manajemen Kategori dan Merek',
                'category' => 'Admin',
                'description' => 'Admin dapat mengelola kategori dan merek produk.',
                'content' => 'Data kategori dan merek digunakan untuk mengorganisasi katalog.',
            ],
            [
                'code' => 'ADM-04',
                'title' => 'Manajemen Pesanan',
                'category' => 'Admin',
                'description' => 'Admin dapat mengelola data dan status pesanan pelanggan.',
                'content' => 'Pengelolaan mencakup informasi pesanan dan proses pengiriman.',
            ],
            [
                'code' => 'ADM-05',
                'title' => 'Manajemen Promo dan Voucher',
                'category' => 'Admin',
                'description' => 'Admin dapat mengelola promo, diskon, dan voucher toko.',
                'content' => 'Fitur digunakan untuk mengatur penawaran kepada pelanggan.',
            ],

            // SUPER ADMIN
            [
                'code' => 'SUP-01',
                'title' => 'Pengelolaan Akun',
                'category' => 'Super Admin',
                'description' => 'Dokumentasi pengelolaan akun dan hak akses pengguna tingkat administrator.',
                'content' => 'Ruang lingkup suspend, aktivasi, dan penghapusan akun harus disesuaikan dengan implementasi aplikasi Sprylo.',
            ],

            // NOTIFIKASI EMAIL
            [
                'code' => 'MAIL-01',
                'title' => 'Konfirmasi Pesanan',
                'category' => 'Notifikasi Email',
                'description' => 'Email konfirmasi dikirim kepada pelanggan setelah proses pemesanan.',
                'content' => 'Mailable: OrderConfirmationMail. Template: emails.order-confirmation.',
            ],
            [
                'code' => 'MAIL-02',
                'title' => 'Pengingat Keranjang Belanja',
                'category' => 'Notifikasi Email',
                'description' => 'Email pengingat dikirim kepada pelanggan terkait keranjang yang ditinggalkan.',
                'content' => 'Mailable: AbandonedCartMail. Template: emails.abandoned-cart.',
            ],
            [
                'code' => 'MAIL-03',
                'title' => 'Penerbitan Voucher',
                'category' => 'Notifikasi Email',
                'description' => 'Email dikirim ketika voucher diterbitkan untuk pelanggan.',
                'content' => 'Mailable: VoucherIssuedMail. Template: emails.voucher-issued.',
            ],
        ];

        foreach ($items as $item) {
            DB::table('documentations')->updateOrInsert(
                ['code' => $item['code']],
                array_merge($item, [
                    'status' => 'tersedia',
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
