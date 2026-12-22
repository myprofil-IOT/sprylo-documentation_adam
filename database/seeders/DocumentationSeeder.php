<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentationSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $data = [

            // 1. PELANGGAN
            [
                'code' => 'DOC-001',
                'title' => 'Dokumentasi Fitur Pelanggan',
                'category' => 'Pelanggan',
                'description' => 'Inventarisasi fitur dan fungsi yang tersedia pada sisi pelanggan aplikasi Sprylo.',
                'content' => <<<'HTML'
<h3>A. Beranda dan Navigasi</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Beranda</td><td>Menampilkan halaman utama toko.</td></tr>
<tr><td>Hero Banner</td><td>Menampilkan banner dan promosi produk.</td></tr>
<tr><td>Produk Trending</td><td>Menampilkan produk yang sedang ditonjolkan.</td></tr>
<tr><td>Pencarian Produk</td><td>Mencari produk berdasarkan kata kunci.</td></tr>
<tr><td>Login dan Logout</td><td>Mengelola sesi akun pelanggan.</td></tr>
</table>

<h3>B. Katalog dan Produk</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Daftar Produk</td><td>Menampilkan katalog produk.</td></tr>
<tr><td>Filter Kategori</td><td>Menyaring produk berdasarkan kategori.</td></tr>
<tr><td>Filter Harga</td><td>Menyaring produk berdasarkan rentang harga.</td></tr>
<tr><td>Filter Brand</td><td>Menyaring produk berdasarkan merek.</td></tr>
<tr><td>Detail Produk</td><td>Menampilkan informasi lengkap produk.</td></tr>
<tr><td>Wishlist</td><td>Menyimpan produk pilihan pelanggan.</td></tr>
<tr><td>Perbandingan Produk</td><td>Membandingkan informasi beberapa produk.</td></tr>
</table>

<h3>C. Keranjang dan Transaksi</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Keranjang</td><td>Melihat dan mengelola produk yang akan dibeli.</td></tr>
<tr><td>Promo</td><td>Menggunakan kode promo yang tersedia.</td></tr>
<tr><td>Checkout</td><td>Mengisi informasi penerima dan membuat pesanan.</td></tr>
<tr><td>Lokasi Pengiriman</td><td>Menentukan lokasi tujuan pengiriman.</td></tr>
<tr><td>Pembayaran</td><td>Menyediakan pilihan QRIS dan transfer bank.</td></tr>
<tr><td>Konfirmasi Pesanan</td><td>Menampilkan informasi pesanan setelah checkout.</td></tr>
<tr><td>Invoice Check</td><td>Memeriksa informasi tagihan pesanan.</td></tr>
<tr><td>Pelacakan Pesanan</td><td>Melihat perkembangan pengiriman pesanan.</td></tr>
</table>

<h3>D. Informasi dan Bantuan</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Tentang Toko</td><td>Menampilkan informasi perusahaan.</td></tr>
<tr><td>Kontak</td><td>Menyediakan informasi kontak dan formulir pesan.</td></tr>
<tr><td>FAQ</td><td>Menampilkan pertanyaan yang sering diajukan.</td></tr>
<tr><td>Pusat Bantuan</td><td>Menyediakan informasi bantuan pelanggan.</td></tr>
<tr><td>Kebijakan Privasi</td><td>Menampilkan informasi kebijakan privasi.</td></tr>
<tr><td>Newsletter</td><td>Menyediakan pendaftaran informasi melalui email.</td></tr>
</table>

<p><strong>Catatan:</strong> Dokumentasi pelanggan merupakan inventarisasi fitur berdasarkan source code, bukan pernyataan bahwa seluruh fitur telah diuji.</p>
HTML,
                'file_path' => null,
                'status' => 'tersedia',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // 2. ADMIN
            [
                'code' => 'DOC-002',
                'title' => 'Dokumentasi Fitur Admin',
                'category' => 'Admin',
                'description' => 'Dokumentasi fungsi pengelolaan sistem Sprylo melalui panel administrator.',
                'content' => <<<'HTML'
<h3>A. Pengelolaan Produk</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Kelola Produk</td><td>Menambah, melihat, mengubah, dan menghapus produk.</td></tr>
<tr><td>Kelola Kategori</td><td>Mengelola kategori produk.</td></tr>
<tr><td>Kelola Brand</td><td>Mengelola merek produk.</td></tr>
<tr><td>Pergerakan Stok</td><td>Melihat perubahan dan pergerakan stok.</td></tr>
</table>

<h3>B. Pesanan dan Pengiriman</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Daftar Pesanan</td><td>Melihat pesanan pelanggan.</td></tr>
<tr><td>Detail Pesanan</td><td>Melihat rincian pesanan.</td></tr>
<tr><td>Ubah Status Pesanan</td><td>Memperbarui status pesanan.</td></tr>
<tr><td>Proses Pengiriman</td><td>Mengelola proses pengiriman.</td></tr>
<tr><td>Perkembangan Pengiriman</td><td>Memperbarui informasi pelacakan.</td></tr>
<tr><td>Jadwal Pengiriman</td><td>Mengelola jadwal dan slot pengiriman.</td></tr>
<tr><td>Invoice Pesanan</td><td>Membuat dan mengunduh invoice PDF.</td></tr>
<tr><td>Hapus Pesanan</td><td>Menghapus data pesanan melalui administrasi.</td></tr>
</table>

<h3>C. Promosi dan Diskon</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Kelola Diskon</td><td>Membuat, melihat, mengubah, dan menghapus diskon.</td></tr>
<tr><td>Flash Sale</td><td>Mengelola program penjualan kilat.</td></tr>
<tr><td>Kode Promo</td><td>Membuat dan mengelola kode promo.</td></tr>
<tr><td>Aturan Voucher</td><td>Mengelola ketentuan penggunaan voucher.</td></tr>
<tr><td>Banner Promosi</td><td>Mengelola banner promosi website.</td></tr>
<tr><td>Abandoned Cart</td><td>Melihat keranjang terbengkalai dan mengirim pengingat.</td></tr>
</table>

<h3>D. Pelanggan dan Akun</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Daftar Pelanggan</td><td>Melihat informasi akun pelanggan.</td></tr>
<tr><td>Aktifkan Akun</td><td>Mengaktifkan kembali akun pelanggan.</td></tr>
<tr><td>Ban / Suspend</td><td>Membatasi akun pelanggan sesuai fungsi administrasi.</td></tr>
</table>

<h3>E. Konten dan Informasi Website</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Kelola FAQ</td><td>Mengelola pertanyaan dan jawaban.</td></tr>
<tr><td>Kelola Halaman</td><td>Mengelola konten halaman website.</td></tr>
<tr><td>Kelola Navigasi</td><td>Mengelola tautan navigasi.</td></tr>
<tr><td>Pengaturan Website</td><td>Mengelola informasi dan konfigurasi website.</td></tr>
<tr><td>Informasi Kontak</td><td>Mengelola informasi kontak dan jam operasional.</td></tr>
</table>

<h3>F. Newsletter</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Daftar Newsletter</td><td>Melihat pelanggan yang berlangganan newsletter.</td></tr>
<tr><td>Ekspor Newsletter</td><td>Mengunduh data pelanggan newsletter.</td></tr>
<tr><td>Hapus Newsletter</td><td>Menghapus data pelanggan newsletter.</td></tr>
</table>

<h3>G. Laporan dan Aktivitas</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Laporan Keuangan</td><td>Melihat ringkasan laporan berdasarkan transaksi.</td></tr>
<tr><td>Unduh Laporan</td><td>Mengunduh laporan dalam format yang tersedia.</td></tr>
<tr><td>Log Aktivitas</td><td>Melihat aktivitas administrasi.</td></tr>
<tr><td>Ekspor Log</td><td>Mengekspor catatan aktivitas.</td></tr>
</table>

<h3>H. Akses Administrator</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Login Admin</td><td>Masuk ke panel administrator.</td></tr>
<tr><td>Logout Admin</td><td>Mengakhiri sesi administrator.</td></tr>
</table>

<p><strong>Catatan:</strong> Daftar ini merupakan inventarisasi fitur berdasarkan route, controller, dan halaman admin yang diperiksa.</p>
HTML,
                'file_path' => null,
                'status' => 'tersedia',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // 3. SUPER ADMIN
            [
                'code' => 'DOC-003',
                'title' => 'Dokumentasi Hak Akses Super Admin',
                'category' => 'Super Admin',
                'description' => 'Gambaran hak akses tingkat tertinggi dalam pengelolaan akun pengguna.',
                'content' => <<<'HTML'
<h3>Pengelolaan Akun Pengguna</h3>
<table>
<tr><th>Fitur</th><th>Fungsi</th></tr>
<tr><td>Suspend Pengguna</td><td>Membatasi akses pengguna terhadap sistem.</td></tr>
<tr><td>Penghapusan Akun</td><td>Mengeluarkan atau menghapus akun pengguna sesuai kewenangan.</td></tr>
</table>

<h3>Perbedaan Hak Akses</h3>
<table>
<tr><th>Role</th><th>Wewenang Utama</th></tr>
<tr><td>Pelanggan</td><td>Menggunakan fitur belanja dan layanan website.</td></tr>
<tr><td>Admin</td><td>Mengelola operasional dan konten sistem.</td></tr>
<tr><td>Super Admin</td><td>Mengelola akses akun pada tingkat administrator.</td></tr>
</table>

<p><strong>Catatan:</strong> Bagian ini merupakan ringkasan ruang lingkup berdasarkan penjelasan role pada instruksi proyek. Detail kewenangan Super Admin perlu disesuaikan dengan implementasi aktual aplikasi.</p>
HTML,
                'file_path' => null,
                'status' => 'tersedia',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // 4. INVENTARISASI EMAIL
            [
                'code' => 'DOC-004',
                'title' => 'Inventarisasi Notifikasi Email',
                'category' => 'Notifikasi Email',
                'description' => 'Daftar tiga jenis notifikasi email yang ditemukan pada source code Sprylo.',
                'content' => <<<'HTML'
<h3>Daftar Notifikasi Email</h3>
<table>
<tr><th>No.</th><th>Notifikasi</th><th>Pemicu</th><th>Penerima</th></tr>
<tr>
<td>1</td>
<td>Konfirmasi Pesanan</td>
<td>Checkout berhasil dan proses checkout memanggil OrderConfirmationMail.</td>
<td>Email pada data pesanan.</td>
</tr>
<tr>
<td>2</td>
<td>Pengingat Keranjang</td>
<td>Admin menjalankan aksi pengingat abandoned cart.</td>
<td>Email pada data abandoned cart.</td>
</tr>
<tr>
<td>3</td>
<td>Voucher Diterbitkan</td>
<td>VoucherIssuer memanggil VoucherIssuedMail.</td>
<td>Email pelanggan yang diteruskan ke VoucherIssuer.</td>
</tr>
</table>

<h3>Referensi Source Code</h3>
<table>
<tr><th>File</th><th>Keterangan</th></tr>
<tr><td>app/Mail/OrderConfirmationMail.php</td><td>Mailable konfirmasi pesanan.</td></tr>
<tr><td>app/Mail/AbandonedCartMail.php</td><td>Mailable pengingat keranjang.</td></tr>
<tr><td>app/Mail/VoucherIssuedMail.php</td><td>Mailable penerbitan voucher.</td></tr>
<tr><td>CheckoutController.php</td><td>Pemanggilan email konfirmasi pesanan.</td></tr>
<tr><td>AbandonedCartController.php</td><td>Pemanggilan email pengingat keranjang.</td></tr>
<tr><td>VoucherIssuer.php</td><td>Pemanggilan email voucher.</td></tr>
</table>
HTML,
                'file_path' => null,
                'status' => 'tersedia',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // 5. PENGUJIAN EMAIL
            [
                'code' => 'DOC-005',
                'title' => 'Dokumentasi Pengujian Notifikasi Email',
                'category' => 'Pengujian Email',
                'description' => 'Skenario dan hasil yang diharapkan dari pengujian tiga notifikasi email Sprylo.',
                'content' => <<<'HTML'
<h3>Persiapan Pengujian</h3>
<ul>
<li>Pastikan Apache dan MySQL berjalan.</li>
<li>Pastikan konfigurasi database aplikasi tersedia.</li>
<li>Gunakan SMTP pengujian atau mailbox sandbox.</li>
<li>Jangan membagikan password SMTP, APP_KEY, maupun token.</li>
<li>Jalankan php artisan config:clear setelah mengubah konfigurasi.</li>
</ul>

<h3>Skenario Pengujian</h3>
<table>
<tr><th>No.</th><th>Fitur</th><th>Langkah Pengujian</th><th>Hasil yang Diharapkan</th><th>Status</th></tr>
<tr>
<td>1</td>
<td>Konfirmasi Pesanan</td>
<td>Lakukan checkout menggunakan alamat email uji.</td>
<td>Email diterima dan menampilkan nomor serta informasi pesanan.</td>
<td>Belum diuji</td>
</tr>
<tr>
<td>2</td>
<td>Pengingat Keranjang</td>
<td>Siapkan abandoned cart akun uji dan jalankan aksi Remind dari panel admin.</td>
<td>Email diterima dengan nama produk dan tautan pemulihan keranjang.</td>
<td>Belum diuji</td>
</tr>
<tr>
<td>3</td>
<td>Voucher Diterbitkan</td>
<td>Jalankan penerbitan voucher untuk pelanggan uji.</td>
<td>Email diterima dan menampilkan kode voucher.</td>
<td>Belum diuji</td>
</tr>
</table>

<h3>Format Pencatatan Hasil</h3>
<table>
<tr><th>Informasi</th><th>Keterangan</th></tr>
<tr><td>Tanggal Pengujian</td><td>Diisi saat pengujian dilakukan.</td></tr>
<tr><td>Fitur yang Diuji</td><td>Nama notifikasi email.</td></tr>
<tr><td>Mailbox Uji</td><td>Alamat email uji, disamarkan bila diperlukan.</td></tr>
<tr><td>Hasil Aktual</td><td>Berhasil atau Gagal setelah pengujian.</td></tr>
<tr><td>Bukti</td><td>Screenshot mailbox atau log pengiriman.</td></tr>
<tr><td>Catatan Error</td><td>Informasi kendala jika ditemukan.</td></tr>
</table>

<h3>Kesimpulan</h3>
<p>Source code menunjukkan tiga jenis notifikasi email yang telah diinventarisasi. Pengujian pengiriman aktual perlu dibuktikan melalui mailbox atau log layanan email pengujian.</p>
HTML,
                'file_path' => null,
                'status' => 'tersedia',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // Hindari data ganda saat seeder dijalankan ulang.
        DB::table('documentations')
            ->whereIn('code', array_column($data, 'code'))
            ->delete();

        DB::table('documentations')->insert($data);
    }
}
