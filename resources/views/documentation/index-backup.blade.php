
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Sprylo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f6f8fc;
            color: #263247;
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e8edf5;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: #2457d6;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            gap: 24px;
            font-size: 14px;
            color: #58657a;
        }

        .nav-links a:hover {
            color: #2457d6;
        }

        .container {
            width: 86%;
            max-width: 1180px;
            margin: auto;
        }

        .hero {
            background: #172b4d;
            color: white;
            padding: 75px 0;
        }

        .hero-label {
            color: #9dbaff;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: 42px;
            line-height: 1.2;
            margin: 18px 0;
            max-width: 650px;
        }

        .hero p {
            color: #d5deed;
            max-width: 620px;
            font-size: 16px;
        }

        .hero-button {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 22px;
            border-radius: 7px;
            background: #4778ed;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: -30px;
            position: relative;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(20, 40, 80, 0.06);
            border: 1px solid #edf0f5;
        }

        .summary-card span {
            color: #7b8799;
            font-size: 13px;
        }

        .summary-card h2 {
            color: #2457d6;
            font-size: 28px;
            margin-top: 5px;
        }

        .content {
            padding: 65px 0;
        }

        .section {
            margin-bottom: 55px;
            scroll-margin-top: 90px;
        }

        .section-heading {
            margin-bottom: 20px;
        }

        .section-heading small {
            color: #4778ed;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .section-heading h2 {
            font-size: 27px;
            color: #172b4d;
            margin-top: 5px;
        }

        .section-heading p {
            color: #748096;
            margin-top: 5px;
            font-size: 14px;
        }

        .table-wrap {
            overflow-x: auto;
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 14px;
            vertical-align: top;
        }

        th {
            background: #f1f5fc;
            color: #43516a;
            font-size: 13px;
        }

        td {
            color: #59667b;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .code {
            color: #2457d6;
            font-weight: bold;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            background: #e8f5ee;
            color: #218451;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .empty {
            padding: 25px;
            background: white;
            border: 1px dashed #cbd5e4;
            border-radius: 10px;
            color: #7b8799;
            font-size: 14px;
        }

        .footer {
            background: #172b4d;
            color: #cbd5e4;
            text-align: center;
            padding: 25px;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-links {
                gap: 12px;
                font-size: 12px;
            }

            .hero h1 {
                font-size: 34px;
            }
        }

        @media (max-width: 550px) {
            .navbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .nav-links {
                flex-wrap: wrap;
            }

            .container {
                width: 90%;
            }

            .summary {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .summary-card {
                padding: 15px;
            }

            .hero {
                padding: 55px 0;
            }

            .hero h1 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

    @php
        $documentations = $documentations ?? collect();

        $groups = [
    'Pelanggan' => [
        'id' => 'pelanggan',
        'description' => 'Dokumentasi fitur dan hak akses pengguna dengan peran pelanggan.'
    ],

    'Admin' => [
        'id' => 'admin',
        'description' => 'Dokumentasi fitur dan hak akses pengguna dengan peran admin.'
    ],

    'Super Admin' => [
        'id' => 'super-admin',
        'description' => 'Dokumentasi hak akses dan pengelolaan akun tingkat administrator.'
    ],

    'Notifikasi Email' => [
        'id' => 'email',
        'description' => 'Daftar notifikasi email yang tersedia pada sistem Sprylo.'
    ],

    'Pengujian Email' => [
        'id' => 'pengujian',
        'description' => 'Dokumentasi hasil pengujian fitur notifikasi email.'
    ],
];

        $countFor = function ($category) use ($documentations) {
            return $documentations->filter(function ($item) use ($category) {
                return strtolower(trim($item->category)) === strtolower($category);
            })->count();
        };
    @endphp

    <nav class="navbar">
        <a href="#" class="brand">SPRYLO.</a>

        <div class="nav-links">
            <a href="#super-admin">Super Admin</a>
            <a href="#beranda">Beranda</a>
            <a href="#pelanggan">Pelanggan</a>
            <a href="#admin">Admin</a>
            <a href="#email">Notifikasi Email</a>
            <a href="#pengujian">Pengujian</a>
        </div>
    </nav>

    <header class="hero" id="beranda">
        <div class="container">
            <div class="hero-label">Dokumentasi Sistem</div>
            <h1>Panduan Fitur dan Hak Akses Sprylo</h1>
            <p>
                Halaman dokumentasi yang berisi informasi mengenai fitur,
                hak akses pengguna, notifikasi email, serta pengujian sistem Sprylo.
            </p>
            <a href="#dokumentasi" class="hero-button">Lihat Dokumentasi</a>
        </div>
    </header>

    <main class="container">

    </main>

    <footer class="footer">
        © {{ date('Y') }} Sprylo — Dokumentasi Sistem
    </footer>

</body>
</html>
