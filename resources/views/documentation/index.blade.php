<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dokumentasi Sistem | Sprylo</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --ink: #111827;
            --navy: #171b2d;
            --purple: #5946df;
            --yellow: #efc52e;
            --muted: #778092;
            --paper: #fafaf7;
            --line: #e9e9e3
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        html {
            scroll-behavior: smooth
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--paper);
            color: var(--ink);
            line-height: 1.65
        }

        a {
            text-decoration: none;
            color: inherit
        }

        button {
            font: inherit;
            cursor: pointer
        }

        .container {
            width: min(1160px, 90%);
            margin: auto
        }

        .navbar {
            height: 76px;
            background: #fafaf7ed;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            position: sticky;
            top: 0;
            z-index: 20;
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(15px)
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1.5px
        }

        .logo span,
        .accent {
            color: var(--yellow)
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            font-size: 13px;
            font-weight: 600
        }

        .nav-links a:hover {
            color: var(--purple)
        }

        .nav-cta,
        .primary-btn {
            background: #111;
            color: white;
            padding: 12px 20px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            gap: 12px;
            align-items: center;
            transition: .25s
        }

        .nav-cta:hover,
        .primary-btn:hover {
            background: var(--purple);
            transform: translateY(-2px)
        }

        .menu-toggle {
            display: none;
            border: 0;
            background: none;
            font-size: 24px
        }

        .hero {
            padding: 80px 0 55px;
            overflow: hidden
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1.12fr;
            align-items: center;
            gap: 55px
        }

        .eyebrow {
            color: #a18b13;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 800
        }

        .hero h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(38px, 5vw, 62px);
            line-height: 1.12;
            letter-spacing: -2.8px;
            margin: 17px 0
        }

        .hero-copy {
            font-size: 14px;
            color: #777e88;
            max-width: 450px;
            line-height: 1.9
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 26px
        }

        .secondary-btn {
            border: 1px solid #e5e4dc;
            border-radius: 30px;
            padding: 11px 19px;
            font-size: 12px;
            font-weight: 700
        }

        .laptop-area {
            position: relative;
            padding: 25px 10px
        }

        .laptop {
            position: relative;
            background: #171717;
            border: 9px solid #202124;
            border-radius: 14px 14px 7px 7px;
            padding: 7px;
            box-shadow: 0 25px 65px #18213b2a;
            transform: perspective(1000px) rotateY(-5deg) rotateX(2deg)
        }

        .laptop img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 1.05/1;
            object-fit: cover;
            object-position: top;
            border-radius: 4px
        }

        .laptop-base {
            width: 108%;
            height: 13px;
            background: linear-gradient(#d7d8db, #85878d);
            margin-left: -4%;
            border-radius: 2px 2px 12px 12px;
            box-shadow: 0 12px 22px #1112
        }

        .float-tag {
            position: absolute;
            background: white;
            padding: 12px 16px;
            border-radius: 12px;
            box-shadow: 0 12px 35px #1112;
            font-size: 11px;
            font-weight: 700
        }

        .tag-one {
            top: 0;
            right: 0
        }

        .tag-two {
            bottom: 35px;
            left: -15px
        }

        .tag-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #43bb82;
            border-radius: 50%;
            margin-right: 6px
        }

        .intro {
            padding: 76px 0 92px;
            background: linear-gradient(180deg, #fafaf7 0%, #f5f4ee 100%)
        }

        .intro-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
            gap: clamp(38px, 6vw, 82px);
            align-items: center
        }

        .intro-art {
            min-height: 350px;
            padding: 30px;
            border: 1px solid #e8e5d8;
            border-radius: 26px;
            background: radial-gradient(circle at 15% 15%, #fffdf3 0, transparent 38%), linear-gradient(135deg, #eeecdc, #f8f6eb);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 18px 50px #28251a0b
        }

        .intro-art:before,
        .intro-art:after {
            content: "";
            position: absolute;
            border: 1px solid #ded9c7;
            border-radius: 50%;
            width: 390px;
            height: 390px;
            pointer-events: none
        }

        .intro-art:after {
            width: 290px;
            height: 290px
        }

        .dashboard-preview {
            width: 100%;
            max-width: 490px;
            min-height: 270px;
            display: grid;
            grid-template-columns: 112px minmax(0, 1fr);
            background: white;
            border: 1px solid #e8e6df;
            border-radius: 17px;
            overflow: hidden;
            position: relative;
            z-index: 1;
            box-shadow: 0 24px 55px #1717171c;
            transform: translateY(-5px)
        }

        .dashboard-sidebar {
            background: linear-gradient(180deg, #1b2035, #111629);
            color: white;
            padding: 20px 11px
        }

        .mini-logo {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 25px;
            letter-spacing: -.5px
        }

        .mini-logo span {
            color: var(--yellow)
        }

        .mini-menu {
            font-size: 9px;
            padding: 9px 8px;
            margin-bottom: 7px;
            color: #c5c7d1;
            border-radius: 7px;
            white-space: nowrap
        }

        .mini-menu.active {
            background: var(--purple);
            color: white;
            box-shadow: 0 5px 14px #5946df55
        }

        .dashboard-content {
            padding: 23px 18px;
            min-width: 0
        }

        .dashboard-label {
            color: #a0a3ad;
            font-size: 8px;
            letter-spacing: 1.5px;
            font-weight: 700
        }

        .dashboard-content h3 {
            font-size: 21px;
            letter-spacing: -.6px;
            margin: 5px 0 17px;
            color: #202438
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px
        }

        .mini-card {
            padding: 13px 11px;
            background: #f8f7f3;
            border: 1px solid #f0eee7;
            border-radius: 10px;
            min-width: 0
        }

        .mini-card span,
        .mini-card small {
            display: block;
            font-size: 8px;
            color: #858585;
            white-space: nowrap
        }

        .mini-card strong {
            display: block;
            font-size: 21px;
            line-height: 1.2;
            margin: 7px 0 5px;
            color: #202438
        }

        .mini-card small {
            color: #35a779
        }

        .chart-card {
            background: #faf9f6;
            border: 1px solid #f0eee7;
            margin-top: 11px;
            padding: 12px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 700;
            color: #55596a
        }

        .chart-bars {
            height: 58px;
            display: flex;
            align-items: end;
            gap: 10px;
            margin-top: 8px
        }

        .chart-bars i {
            flex: 1;
            background: linear-gradient(to top, var(--purple), #a99afc);
            border-radius: 4px 4px 0 0;
            min-width: 5px
        }

        .dashboard-floating {
            position: absolute;
            right: 16px;
            bottom: 16px;
            background: white;
            padding: 11px 15px;
            border: 1px solid #efeee8;
            border-radius: 11px;
            box-shadow: 0 10px 28px #1112;
            font-size: 10px;
            font-weight: 700;
            z-index: 2;
            color: #33394b
        }

        .intro-copy {
            max-width: 570px;
            padding: 8px 0
        }

        .intro-copy .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 11px;
            background: #f0eedf;
            border-radius: 30px;
            letter-spacing: 1.4px
        }

        .intro-copy h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(27px, 3vw, 38px);
            line-height: 1.22;
            letter-spacing: -1.2px;
            margin: 17px 0 15px;
            color: #171b2d
        }

        .intro-copy p {
            font-size: 14px;
            line-height: 1.9;
            color: #737b88;
            max-width: 540px
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 28px
        }

        .stat {
            padding: 17px 14px;
            background: #fff;
            border: 1px solid #ebe9e1;
            border-radius: 14px;
            box-shadow: 0 8px 22px #17171708;
            min-width: 0
        }

        .stat strong {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(23px, 2.4vw, 30px);
            line-height: 1.1;
            color: #171b2d;
            margin-bottom: 7px
        }

        .stat small {
            display: block;
            font-size: 9px;
            line-height: 1.5;
            color: #858b96;
            letter-spacing: .8px;
            font-weight: 700
        }

        .overview {
            background: linear-gradient(115deg, #151515 0%, #191919 62%, #21170f 100%);
            color: white;
            padding: 82px 0;
            position: relative;
            overflow: hidden
        }

        .overview:after {
            content: "";
            position: absolute;
            width: 450px;
            height: 350px;
            background: #6b2c12;
            filter: blur(120px);
            opacity: .22;
            right: 0;
            bottom: -130px
        }

        .overview h2 {
            font-size: 32px;
            margin: 8px 0
        }

        .overview-desc {
            font-size: 13px;
            color: #aaa;
            max-width: 520px
        }

        .overview-list {
            margin-top: 34px;
            position: relative;
            z-index: 1;
            max-width: 1000px
        }

        .overview-row {
            display: grid;
            grid-template-columns: 55px minmax(170px, .8fr) minmax(220px, 1.2fr) 25px;
            align-items: center;
            gap: 18px;
            padding: 20px 12px;
            border-bottom: 1px solid #ffffff18;
            transition: .25s;
            border-radius: 8px
        }

        .overview-row:hover {
            padding-left: 17px;
            background: #ffffff08
        }

        .overview-number {
            color: var(--yellow);
            font-weight: 800
        }

        .overview-row strong {
            font-size: 13px
        }

        .overview-row p {
            font-size: 11px;
            color: #aaa
        }

        .overview-row b {
            color: var(--yellow)
        }

        .docs {
            padding: 92px 0 105px
        }

        .section-head {
            margin-bottom: 32px
        }

        .section-head h2 {
            font-size: 34px;
            letter-spacing: -1px;
            margin: 6px 0
        }

        .section-head p {
            font-size: 13px;
            color: var(--muted)
        }

        .doc-tabs {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding: 5px 2px 17px;
            scrollbar-width: thin
        }

        .doc-tab {
            flex: 0 0 205px;
            text-align: left;
            background: white;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 20px;
            transition: .25s;
            min-height: 120px;
            box-shadow: 0 5px 18px #17171706
        }

        .doc-tab:hover {
            transform: translateY(-3px)
        }

        .doc-tab.active {
            background: var(--navy);
            color: white;
            border-color: var(--navy)
        }

        .doc-tab .number {
            font-size: 10px;
            color: #b7a32c;
            font-weight: 800
        }

        .doc-tab strong {
            display: block;
            font-size: 14px;
            margin: 7px 0 3px
        }

        .doc-tab small {
            font-size: 10px;
            color: var(--muted)
        }

        .doc-tab.active small {
            color: #c1c5d0
        }

        .doc-panel {
            display: none;
            background: white;
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 34px;
            margin-top: 12px;
            box-shadow: 0 15px 40px #17171708
        }

        .doc-panel.active {
            display: block;
            animation: appear .3s ease
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(8px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 23px
        }

        .panel-head h3 {
            font-size: 23px
        }

        .panel-head p {
            font-size: 12px;
            color: var(--muted)
        }

        .count-pill {
            background: #f3f0dc;
            color: #86701a;
            border-radius: 30px;
            padding: 8px 13px;
            font-size: 11px;
            font-weight: 700
        }

        .feature-groups {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px
        }

        .feature-group {
            border: 1px solid var(--line);
            border-radius: 15px;
            overflow: hidden;
            background: #fff
        }

        .group-title {
            background: #f5f4ed;
            padding: 14px 17px;
            font-size: 12px;
            font-weight: 800;
            color: #33394b
        }

        .feature-list {
            padding: 4px 16px
        }

        .feature {
            display: grid;
            grid-template-columns: 32px 1fr;
            gap: 10px;
            padding: 14px 0;
            border-bottom: 1px solid #f0f0ec
        }

        .feature:last-child {
            border: 0
        }

        .feature-no {
            font-size: 11px;
            color: #b49b20;
            font-weight: 800
        }

        .feature strong {
            font-size: 12px;
            display: block;
            margin-bottom: 3px
        }

        .feature p {
            font-size: 11px;
            color: #737b88;
            line-height: 1.7
        }

        .doc-note {
            margin-top: 20px;
            background: #f8f7f1;
            border-radius: 12px;
            padding: 15px;
            font-size: 11px;
            color: #747474
        }

        .horizontal-hint {
            font-size: 10px;
            color: #999;
            margin: 12px 0
        }

        .cta {
            background: linear-gradient(110deg, #111827, #39227d 65%, #7850ed);
            color: white;
            padding: 65px 30px;
            text-align: left;
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            margin: 0 auto 30px;
            width: min(1160px, 90%)
        }

        .cta-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px
        }

        .cta h2 {
            position: relative;
            font-size: clamp(25px, 3vw, 36px);
            line-height: 1.25
        }

        .cta p {
            position: relative;
            font-size: 12px;
            color: #ddd;
            margin-top: 12px;
            max-width: 520px
        }

        .cta-form {
            display: flex;
            background: white;
            padding: 5px;
            border-radius: 30px;
            min-width: min(420px, 100%)
        }

        .cta-form input {
            border: 0;
            outline: 0;
            padding: 10px 15px;
            flex: 1;
            min-width: 0;
            border-radius: 25px;
            font: inherit;
            font-size: 11px
        }

        .cta-form button {
            border: 0;
            background: #111;
            color: white;
            border-radius: 25px;
            padding: 10px 18px;
            font-size: 11px;
            font-weight: 700
        }

        footer {
            background: #111827;
            color: white;
            padding: 40px 0 22px
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 40px
        }

        footer h4 {
            font-size: 12px;
            margin-bottom: 12px
        }

        footer p,
        footer a {
            font-size: 11px;
            color: #aaa;
            display: block;
            margin: 5px 0
        }

        .footer-bottom {
            border-top: 1px solid #ffffff20;
            margin-top: 30px;
            padding-top: 17px;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #aaa
        }

        @media(max-width:800px) {
            .nav-links {
                gap: 13px;
                font-size: 11px
            }

            .hero-grid {
                gap: 25px
            }

            .hero h1 {
                font-size: 42px
            }

            .intro-grid {
                gap: 32px;
                grid-template-columns: 1fr
            }

            .intro-art {
                min-height: 330px;
                padding: 22px
            }

            .dashboard-preview {
                grid-template-columns: 96px minmax(0, 1fr)
            }

            .dashboard-content {
                padding: 18px 12px
            }

            .stats {
                gap: 8px
            }

            .stat {
                padding: 14px 10px
            }

            .feature-groups {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:600px) {
            .navbar {
                height: 65px
            }

            .menu-toggle {
                display: block
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 65px;
                left: 0;
                width: 100%;
                padding: 20px 5%;
                background: var(--paper);
                border-bottom: 1px solid var(--line);
                flex-direction: column;
                align-items: flex-start
            }

            .nav-links.open {
                display: flex
            }

            .nav-cta {
                display: none
            }

            .hero {
                padding: 55px 0 35px
            }

            .hero-grid,
            .intro-grid {
                grid-template-columns: 1fr
            }

            .hero h1 {
                font-size: 42px
            }

            .laptop-area {
                margin: 20px 8px 10px
            }

            .intro {
                padding: 55px 0 65px
            }

            .intro-grid {
                grid-template-columns: 1fr;
                gap: 32px
            }

            .intro-art {
                min-height: 265px;
                padding: 16px;
                order: 1
            }

            .intro-copy {
                order: 2;
                max-width: none
            }

            .dashboard-preview {
                grid-template-columns: 88px minmax(0, 1fr);
                min-height: 230px
            }

            .dashboard-sidebar {
                padding: 16px 8px
            }

            .dashboard-content {
                padding: 15px 10px
            }

            .dashboard-content h3 {
                font-size: 18px
            }

            .mini-card {
                padding: 10px 8px
            }

            .mini-card strong {
                font-size: 17px
            }

            .chart-bars {
                height: 45px
            }

            .dashboard-floating {
                right: 9px;
                bottom: 9px
            }

            .intro-copy h2 {
                font-size: 29px
            }

            .intro-copy p {
                font-size: 13px
            }

            .stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 8px;
                margin-top: 22px
            }

            .stat {
                padding: 13px 9px
            }

            .stat strong {
                font-size: 22px
            }

            .stat small {
                font-size: 8px;
                letter-spacing: .4px
            }

            .overview {
                padding: 55px 0
            }

            .overview h2,
            .section-head h2 {
                font-size: 27px
            }

            .overview-row {
                grid-template-columns: 30px 1fr 20px;
                gap: 10px;
                padding: 16px 7px
            }

            .overview-row p {
                display: none
            }

            .docs {
                padding: 65px 0 75px
            }

            .doc-panel {
                padding: 19px 14px
            }

            .panel-head {
                align-items: flex-start;
                flex-direction: column
            }

            .doc-tab {
                flex-basis: 175px
            }

            .cta-inner {
                flex-direction: column;
                align-items: flex-start
            }

            .cta-form {
                min-width: 100%
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr
            }

            .footer-grid>div:first-child {
                grid-column: 1/-1
            }

            .footer-bottom {
                gap: 10px;
                flex-direction: column
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <a href="#home" class="logo">SPRYLO<span>.</span></a>
        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
        <div class="nav-links" id="navLinks">
            <a href="#home">Beranda</a><a href="#dokumentasi">Dokumentasi</a><a href="#fitur">Fitur Sistem</a><a
                href="#kontak">Informasi</a>
        </div>
        <a href="#dokumentasi" class="nav-cta">Lihat Panduan <span>→</span></a>
    </nav>

    <header class="hero" id="home">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow">Pusat Dokumentasi Sistem Sprylo</div>
                <h1>Panduan Sistem <span class="accent">Sprylo</span> Lengkap &amp; Terstruktur.</h1>
                <p class="hero-copy">Pusat informasi fitur, hak akses pengguna, pengelolaan administrator, dan
                    notifikasi email. Semua panduan disusun agar mudah dipahami dan digunakan.</p>
                <div class="hero-actions"><a href="#dokumentasi" class="primary-btn">Jelajahi Dokumentasi →</a><a
                        href="#fitur" class="secondary-btn">Tentang Sistem</a></div>
            </div>
            <div class="laptop-area">
                <div class="laptop"><img src="{{ asset('images/sprylo-preview.png') }}"
                        alt="Tampilan halaman beranda website Sprylo"></div>
                <div class="laptop-base"></div>
                <div class="float-tag tag-one">✦ Website Sprylo</div>
                <div class="float-tag tag-two"><span class="tag-dot"></span>Dokumentasi Sistem</div>
            </div>
        </div>
    </header>

    <section class="intro">
        <div class="container intro-grid">
            <div class="intro-art">
                <div class="dashboard-preview">
                    <div class="dashboard-sidebar">
                        <div class="mini-logo">SPRYLO<span>.</span></div>
                        <div class="mini-menu active">▦ Dashboard</div>
                        <div class="mini-menu">▣ Produk</div>
                        <div class="mini-menu">▤ Pesanan</div>
                        <div class="mini-menu">♙ Pelanggan</div>
                        <div class="mini-menu">▥ Laporan</div>
                        <div class="mini-menu">⚙ Pengaturan</div>
                    </div>
                    <div class="dashboard-content">
                        <span class="dashboard-label">OVERVIEW SISTEM</span>
                        <h3>Dashboard</h3>
                        <div class="dashboard-cards">
                            <div class="mini-card"><span>♧ Total Pesanan</span><strong>1.250</strong><small>+12% bulan
                                    ini</small></div>
                            <div class="mini-card"><span>♙ Total Pelanggan</span><strong>8.962</strong><small>+8% bulan
                                    ini</small></div>
                        </div>
                        <div class="chart-card">Statistik Aktivitas<div class="chart-bars"><i style="height:35%"></i><i
                                    style="height:55%"></i><i style="height:43%"></i><i style="height:75%"></i><i
                                    style="height:60%"></i><i style="height:90%"></i><i style="height:70%"></i></div>
                        </div>
                    </div>
                </div>
                <div class="dashboard-floating">✦ Sistem Terintegrasi</div>
            </div>
            <div class="intro-copy">
                <div class="eyebrow">Tentang Sistem Sprylo</div>
                <h2>Mengenal Sistem Sprylo<br><span class="accent">Dalam Satu Dokumentasi.</span></h2>
                <p>Sprylo merupakan platform e-commerce yang dilengkapi berbagai fitur untuk pelanggan dan
                    administrator. Dokumentasi ini menjadi panduan terpusat untuk memahami fungsi, alur penggunaan,
                    serta pembagian hak akses di dalam sistem.</p>
                <div class="stats">
                    <div class="stat"><strong>31</strong><small>FITUR PELANGGAN</small></div>
                    <div class="stat"><strong>50+</strong><small>FITUR ADMIN</small></div>
                    <div class="stat"><strong>03</strong><small>NOTIFIKASI EMAIL</small></div>
                </div>
            </div>
        </div>
    </section>

    <section class="overview" id="fitur">
        <div class="container">
            <div class="eyebrow">Panduan Sistem</div>
            <h2>Dokumentasi <span class="accent">Fitur Utama.</span></h2>
            <p class="overview-desc">Kenali pembagian fitur dan tanggung jawab setiap peran dalam sistem Sprylo.</p>
            <div class="overview-list">
                <a class="overview-row" href="#dokumentasi" data-open="pelanggan"><span
                        class="overview-number">01</span><strong>PELANGGAN</strong>
                    <p>Fitur dan hak akses pengguna sebagai pelanggan.</p><b>→</b>
                </a>
                <a class="overview-row" href="#dokumentasi" data-open="admin"><span
                        class="overview-number">02</span><strong>ADMIN</strong>
                    <p>Pengelolaan konten dan operasional toko.</p><b>→</b>
                </a>
                <a class="overview-row" href="#dokumentasi" data-open="superadmin"><span
                        class="overview-number">03</span><strong>SUPER ADMIN</strong>
                    <p>Dokumentasi hak akses tingkat administrator.</p><b>→</b>
                </a>
                <a class="overview-row" href="#dokumentasi" data-open="email"><span
                        class="overview-number">04</span><strong>NOTIFIKASI EMAIL</strong>
                    <p>Inventarisasi notifikasi email sistem Sprylo.</p><b>→</b>
                </a>
                <a class="overview-row" href="#dokumentasi" data-open="pengujian"><span
                        class="overview-number">05</span><strong>PENGUJIAN EMAIL</strong>
                    <p>Daftar skenario pengujian notifikasi email.</p><b>→</b>
                </a>
            </div>
        </div>
    </section>

    <main class="docs" id="dokumentasi">
        <div class="container">
            <div class="section-head">
                <div class="eyebrow">Dokumentasi Lengkap</div>
                <h2>Jelajahi <span class="accent">Dokumentasi Sistem.</span></h2>
                <p>Pilih kategori untuk membaca seluruh fitur dan penjelasannya.</p>
            </div>
            <div class="doc-tabs" role="tablist">
                <button class="doc-tab active" data-tab="pelanggan"><span class="number">01 /
                        CUSTOMER</span><strong>Fitur Pelanggan</strong><small>31 fitur tersedia</small></button>
                <button class="doc-tab" data-tab="admin"><span class="number">02 / ADMIN</span><strong>Fitur
                        Admin</strong><small>Pengelolaan sistem</small></button>
                <button class="doc-tab" data-tab="superadmin"><span class="number">03 / SUPER ADMIN</span><strong>Super
                        Admin</strong><small>Hak akses administrator</small></button>
                <button class="doc-tab" data-tab="email"><span class="number">04 / EMAIL</span><strong>Notifikasi
                        Email</strong><small>3 jenis notifikasi</small></button>
                <button class="doc-tab" data-tab="pengujian"><span class="number">05 / TESTING</span><strong>Pengujian
                        Email</strong><small>Skenario pengujian</small></button>
            </div>
            <p class="horizontal-hint">Geser kategori ke samping untuk melihat dokumentasi lainnya →</p>

            <section class="doc-panel active" id="panel-pelanggan">
                <div class="panel-head">
                    <div>
                        <div class="eyebrow">Dokumentasi DOC-001</div>
                        <h3>Fitur Pelanggan</h3>
                        <p>Daftar fungsi yang tersedia untuk pengguna website Sprylo.</p>
                    </div><span class="count-pill">31 fitur</span>
                </div>
                <div class="feature-groups">
                    <div class="feature-group">
                        <div class="group-title">01. Navigasi dan Penjelajahan</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Beranda</strong>
                                    <p>Menampilkan banner utama, produk tren, penawaran diskon, dan rekomendasi produk.
                                    </p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Navigasi Website</strong>
                                    <p>Berpindah ke halaman utama, katalog, dan halaman lain melalui menu navigasi.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Pencarian Produk</strong>
                                    <p>Mencari produk melalui kolom pencarian pada header website.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">04</span>
                                <div><strong>Katalog / Daftar Produk</strong>
                                    <p>Melihat kumpulan produk beserta informasi ringkas setiap produk.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">05</span>
                                <div><strong>Jelajah Kategori</strong>
                                    <p>Melihat produk berdasarkan kelompok kategori.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">06</span>
                                <div><strong>Jelajah Merek</strong>
                                    <p>Menelusuri produk berdasarkan merek yang tersedia.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">07</span>
                                <div><strong>Filter Produk</strong>
                                    <p>Menyaring berdasarkan kategori, harga, merek, rating, stok, diskon, dan produk
                                        baru.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">08</span>
                                <div><strong>Pengurutan Produk</strong>
                                    <p>Mengurutkan berdasarkan popularitas, harga, produk terbaru, atau rating.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">09</span>
                                <div><strong>Detail Produk</strong>
                                    <p>Melihat gambar, nama, kategori, deskripsi, harga, rating, ulasan, dan stok.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">10</span>
                                <div><strong>Pilihan Varian Produk</strong>
                                    <p>Melihat pilihan varian yang tersedia sebelum pembelian.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">11</span>
                                <div><strong>Pengaturan Jumlah Produk</strong>
                                    <p>Menentukan jumlah produk yang ingin dimasukkan ke keranjang.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">02. Keranjang dan Transaksi</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">12</span>
                                <div><strong>Wishlist</strong>
                                    <p>Menandai produk sebagai favorit dan mengakses daftar produk tersimpan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">13</span>
                                <div><strong>Perbandingan Produk</strong>
                                    <p>Membandingkan beberapa produk melalui fitur compare.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">14</span>
                                <div><strong>Tambah ke Keranjang</strong>
                                    <p>Memasukkan produk ke keranjang dari kartu produk atau halaman detail.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">15</span>
                                <div><strong>Keranjang Belanja</strong>
                                    <p>Melihat produk, mengubah jumlah, melihat subtotal, dan menghapus produk.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">16</span>
                                <div><strong>Informasi Pengiriman di Keranjang</strong>
                                    <p>Melihat estimasi ongkir dan indikator gratis ongkir jika tersedia.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">17</span>
                                <div><strong>Kode Promo</strong>
                                    <p>Memasukkan atau menghapus kode promo untuk potongan harga.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">18</span>
                                <div><strong>Ringkasan Belanja</strong>
                                    <p>Melihat subtotal, ongkir, diskon, PPN, dan total pembayaran.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">19</span>
                                <div><strong>Checkout</strong>
                                    <p>Melanjutkan pembelian dan mengisi informasi pemesanan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">20</span>
                                <div><strong>Alamat / Lokasi Pengiriman</strong>
                                    <p>Mengisi alamat dan menggunakan dukungan peta untuk lokasi pengiriman.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">21</span>
                                <div><strong>Pilihan Pengiriman</strong>
                                    <p>Menentukan informasi pengiriman pada checkout.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">22</span>
                                <div><strong>Pilihan Pembayaran</strong>
                                    <p>Melihat pilihan pembayaran seperti transfer bank dan QRIS.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">23</span>
                                <div><strong>Konfirmasi Checkout</strong>
                                    <p>Melihat konfirmasi bahwa proses pemesanan telah dilanjutkan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">03. Informasi dan Layanan</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">24</span>
                                <div><strong>Pemeriksaan Invoice</strong>
                                    <p>Memeriksa informasi invoice melalui halaman pemeriksaan invoice.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">25</span>
                                <div><strong>Pelacakan Pesanan</strong>
                                    <p>Mencari perkembangan pesanan melalui halaman pelacakan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">26</span>
                                <div><strong>Bantuan / FAQ</strong>
                                    <p>Membaca informasi dan jawaban atas pertanyaan umum.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">27</span>
                                <div><strong>Kontak</strong>
                                    <p>Melihat sarana untuk menghubungi pihak Sprylo.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">28</span>
                                <div><strong>Tentang Sprylo</strong>
                                    <p>Membaca informasi mengenai Sprylo melalui halaman About.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">29</span>
                                <div><strong>Kebijakan Privasi</strong>
                                    <p>Membaca kebijakan privasi yang berlaku pada website.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">30</span>
                                <div><strong>Newsletter</strong>
                                    <p>Mendaftarkan email untuk menerima informasi atau pembaruan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">31</span>
                                <div><strong>Login dan Logout</strong>
                                    <p>Masuk atau keluar dari sesi akun pelanggan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="doc-note"><strong>Halaman informasi pelanggan:</strong> Beranda, Tentang Sprylo, Bantuan,
                    Kontak, Kebijakan Privasi, Kategori, Merek, Toko, Wishlist, Perbandingan Produk, Keranjang,
                    Checkout, Konfirmasi Checkout, Pemeriksaan Invoice, dan Pelacakan Pesanan.</div>
            </section>

            <section class="doc-panel" id="panel-admin">
                <div class="panel-head">
                    <div>
                        <div class="eyebrow">Dokumentasi DOC-002</div>
                        <h3>Fitur Admin</h3>
                        <p>Daftar fitur pengelolaan dan operasional website e-commerce Sprylo.</p>
                    </div><span class="count-pill">10 kelompok fitur</span>
                </div>
                <div class="feature-groups">
                    <div class="feature-group">
                        <div class="group-title">01. Dashboard</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Ringkasan Toko</strong>
                                    <p>Menampilkan ringkasan data toko seperti jumlah pesanan dan produk.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Statistik dan Grafik Pesanan</strong>
                                    <p>Menampilkan data pesanan berdasarkan rentang waktu.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Status Pesanan</strong>
                                    <p>Ringkasan pesanan berdasarkan status dan tautan ke daftar terkait.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">04</span>
                                <div><strong>Produk Terlaris</strong>
                                    <p>Menampilkan produk dengan penjualan tertinggi.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">05</span>
                                <div><strong>Peringatan Stok Rendah</strong>
                                    <p>Menampilkan produk yang stoknya perlu diperhatikan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">06</span>
                                <div><strong>Pesanan Terbaru</strong>
                                    <p>Menampilkan daftar pesanan terbaru.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">07</span>
                                <div><strong>Pembayaran Perlu Diverifikasi</strong>
                                    <p>Akses ke pesanan yang pembayarannya menunggu pemeriksaan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">02. Produk dan Katalog</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Kelola Produk</strong>
                                    <p>Menambah, melihat, mengubah, dan menghapus produk.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Kelola Gambar Produk</strong>
                                    <p>Mengelola gambar yang terhubung dengan produk.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Kelola Kategori</strong>
                                    <p>Menambah, melihat, mengubah, dan menghapus kategori.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">04</span>
                                <div><strong>Kelola Brand</strong>
                                    <p>Menambah, melihat, mengubah, dan menghapus merek.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">05</span>
                                <div><strong>Kelola Pergerakan Stok</strong>
                                    <p>Melihat catatan perubahan stok produk.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">03. Pesanan dan Pengiriman</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Daftar dan Detail Pesanan</strong>
                                    <p>Melihat pesanan pelanggan dan rincian setiap pesanan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Ubah Status Pesanan</strong>
                                    <p>Memperbarui status proses pesanan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Proses Pengiriman</strong>
                                    <p>Mengelola proses dan perkembangan pengiriman.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">04</span>
                                <div><strong>Jadwal Pengiriman</strong>
                                    <p>Melihat pesanan berdasarkan jadwal dan slot pengiriman.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">05</span>
                                <div><strong>Invoice Pesanan</strong>
                                    <p>Membuat, melihat, dan mengunduh invoice PDF.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">06</span>
                                <div><strong>Hapus Pesanan</strong>
                                    <p>Menghapus data pesanan melalui halaman administrasi.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">04. Promosi dan Diskon</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Kelola Diskon dan Flash Sale</strong>
                                    <p>Mengelola program diskon dan penjualan kilat.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Kelola Kode Promo dan Voucher</strong>
                                    <p>Membuat serta mengelola kode promo dan aturan voucher.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Kelola Banner Promosi</strong>
                                    <p>Mengelola banner promosi yang ditampilkan pada website.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">04</span>
                                <div><strong>Kelola Abandoned Cart</strong>
                                    <p>Melihat keranjang yang ditinggalkan dan mengirim pengingat.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">05. Pelanggan dan Akun</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Daftar Pelanggan</strong>
                                    <p>Melihat data akun pelanggan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Aktifkan, Ban, atau Suspend Pelanggan</strong>
                                    <p>Mengelola status dan penangguhan akun pelanggan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Kelola Akun Admin</strong>
                                    <p>Membuat, mengubah, menghapus, dan mengatur status akun admin.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">04</span>
                                <div><strong>Profil dan Kata Sandi Admin</strong>
                                    <p>Melihat profil dan memperbarui kata sandi administrator.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">06. Ulasan, Retur, dan Pesan</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Kelola Ulasan Produk</strong>
                                    <p>Melihat dan mengelola ulasan pelanggan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Kelola Permintaan Retur</strong>
                                    <p>Melihat detail, memperbarui status, dan menghapus data retur.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Pesan Kontak Pelanggan</strong>
                                    <p>Melihat detail dan menghapus pesan formulir kontak.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">07. Konten dan Tampilan Website</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Konten dan Meta Halaman</strong>
                                    <p>Mengelola konten serta informasi meta halaman.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Hero Slide dan Navigasi</strong>
                                    <p>Mengelola slide utama, tautan menu, dan tautan footer.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Teks Antarmuka dan FAQ</strong>
                                    <p>Mengelola teks antarmuka dan pertanyaan umum.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">04</span>
                                <div><strong>Pengaturan Website</strong>
                                    <p>Mengatur nama, tagline, deskripsi, logo, favicon, kontak, jam operasional, dan
                                        tautan sosial.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">08. Newsletter</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Daftar Pelanggan Newsletter</strong>
                                    <p>Melihat alamat email pelanggan newsletter.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Ekspor dan Hapus Data Newsletter</strong>
                                    <p>Mengekspor atau menghapus data pelanggan newsletter.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">09. Laporan dan Aktivitas</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Laporan Keuangan</strong>
                                    <p>Melihat ringkasan laporan keuangan berdasarkan transaksi.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Unduh Laporan</strong>
                                    <p>Mengunduh laporan keuangan dalam format yang disediakan.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Log Aktivitas Admin</strong>
                                    <p>Melihat dan mengekspor catatan aktivitas administrasi.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">10. Akses Administrator</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Login Admin</strong>
                                    <p>Masuk ke area administrator menggunakan akun admin.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Logout Admin</strong>
                                    <p>Mengakhiri sesi administrator.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="doc-note"><strong>Catatan:</strong> Daftar ini merupakan inventarisasi fitur berdasarkan
                    route, controller, dan halaman yang diperiksa. Ketersediaan tindakan dapat bergantung pada hak
                    akses, data, dan kondisi aplikasi. Daftar fitur bukan bukti bahwa setiap fungsi telah diuji.</div>
            </section>

            
<section class="doc-panel" id="panel-superadmin">
    <div class="panel-head">
        <div>
            <div class="eyebrow">Dokumentasi DOC-003</div>
            <h3>Hak Akses Super Admin</h3>
            <p>Dokumentasi lengkap mengenai kewenangan, pengelolaan administrator, log audit, serta keamanan akses Super Admin Sprylo.</p>
        </div>
        <span class="count-pill">6 kelompok fitur</span>
    </div>

    <div class="feature-groups">

        <!-- 01. Ringkasan Peran -->
        <div class="feature-group">
            <div class="group-title">01. Ringkasan Peran Super Admin</div>
            <div class="feature-list">
                <div class="feature">
                    <span class="feature-no">01</span>
                    <div>
                        <strong>Hak Akses Super Admin</strong>
                        <p>Memiliki akses ke seluruh area administrator yang diizinkan untuk role Admin, serta memperoleh akses tambahan ke fitur khusus Super Admin.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">02</span>
                    <div>
                        <strong>Pemeriksaan Hak Akses</strong>
                        <p>Akses khusus diperiksa menggunakan middleware EnsureUserIsSuperAdmin melalui method isSuperAdmin() pada model User.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">03</span>
                    <div>
                        <strong>Menu Khusus Super Admin</strong>
                        <p>Menu Akun Admin dan Log Audit ditampilkan pada sidebar hanya ketika pengguna yang masuk memiliki role Super Admin.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">04</span>
                    <div>
                        <strong>Perbedaan Admin dan Super Admin</strong>
                        <p>Admin dapat menjalankan operasional toko, sedangkan Super Admin memperoleh tambahan kewenangan untuk mengelola akun Admin serta melihat dan mengekspor log audit.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 02. Pengelolaan Akun Admin -->
        <div class="feature-group">
            <div class="group-title">02. Pengelolaan Akun Admin</div>
            <div class="feature-list">
                <div class="feature">
                    <span class="feature-no">01</span>
                    <div>
                        <strong>Daftar Akun Administrator</strong>
                        <p>Melihat daftar akun dengan role admin dan super_admin, termasuk akun administrator yang terdaftar pada sistem.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">02</span>
                    <div>
                        <strong>Tambah Akun Admin</strong>
                        <p>Membuat akun administrator baru melalui halaman pengelolaan akun. Akun yang dibuat otomatis menggunakan role admin dan status aktif.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">03</span>
                    <div>
                        <strong>Ubah Akun Admin</strong>
                        <p>Memperbarui informasi akun Admin berupa nama, alamat email, serta kata sandi apabila diperlukan.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">04</span>
                    <div>
                        <strong>Tangguhkan Akun Admin</strong>
                        <p>Mengubah status akun Admin yang aktif menjadi ditangguhkan sehingga akun tersebut tidak dapat menggunakan akses administrator sesuai aturan sistem.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">05</span>
                    <div>
                        <strong>Aktifkan Kembali Akun Admin</strong>
                        <p>Mengaktifkan kembali akun Admin yang sebelumnya berstatus ditangguhkan.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">06</span>
                    <div>
                        <strong>Hapus Akun Admin</strong>
                        <p>Menghapus akun dengan role admin melalui halaman pengelolaan akun administrator.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">07</span>
                    <div>
                        <strong>Perlindungan Akun Super Admin</strong>
                        <p>Akun dengan role super_admin tidak dapat diedit, diubah statusnya, maupun dihapus melalui fitur pengelolaan akun Admin.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 03. Log Audit -->
        <div class="feature-group">
            <div class="group-title">03. Log Audit</div>
            <div class="feature-list">
                <div class="feature">
                    <span class="feature-no">01</span>
                    <div>
                        <strong>Lihat Log Audit</strong>
                        <p>Melihat catatan aktivitas administrasi yang direkam oleh aplikasi melalui halaman Log Audit.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">02</span>
                    <div>
                        <strong>Ekspor Log Audit</strong>
                        <p>Mengekspor data log audit untuk keperluan dokumentasi maupun pemeriksaan aktivitas administrasi.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">03</span>
                    <div>
                        <strong>Pencatatan Aktivitas</strong>
                        <p>Mencatat aktivitas tertentu, seperti login berhasil, login gagal, dan logout melalui mekanisme Audit.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 04. Keamanan Akses -->
        <div class="feature-group">
            <div class="group-title">04. Pembatasan dan Keamanan Akses</div>
            <div class="feature-list">
                <div class="feature">
                    <span class="feature-no">01</span>
                    <div>
                        <strong>Middleware Super Admin</strong>
                        <p>Route khusus dilindungi middleware super_admin. Pengguna yang bukan Super Admin akan menerima respons HTTP 403 ketika mencoba mengakses fitur tersebut.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">02</span>
                    <div>
                        <strong>Proteksi Route Akun Admin</strong>
                        <p>Kelompok route pengelolaan akun Admin menggunakan middleware auth, admin, dan super_admin untuk membatasi akses sesuai hak pengguna.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">03</span>
                    <div>
                        <strong>Proteksi Route Log Audit</strong>
                        <p>Halaman Log Audit dan fitur ekspornya dilindungi middleware auth, admin, dan super_admin.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">04</span>
                    <div>
                        <strong>Pemisahan Hak Akses Role</strong>
                        <p>Admin biasa tetap dapat menggunakan fitur administrasi umum, tetapi tidak dapat membuka menu maupun route khusus Super Admin.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">05</span>
                    <div>
                        <strong>Pembatasan Pembuatan Akun</strong>
                        <p>Form tambah Admin secara otomatis menetapkan role admin. Fitur tersebut tidak digunakan untuk membuat akun Super Admin.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 05. Login -->
        <div class="feature-group">
            <div class="group-title">05. Login dan Akun Super Admin</div>
            <div class="feature-list">
                <div class="feature">
                    <span class="feature-no">01</span>
                    <div>
                        <strong>Login Administrator</strong>
                        <p>Super Admin masuk melalui halaman login administrator yang sama dengan Admin, bukan melalui halaman login terpisah.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">02</span>
                    <div>
                        <strong>Validasi Role</strong>
                        <p>Proses login menggunakan pemeriksaan isAdmin(). Model User mengenali role admin maupun super_admin sebagai akun administrator.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">03</span>
                    <div>
                        <strong>Status Akun</strong>
                        <p>Akun harus memenuhi aturan status yang berlaku agar dapat mengakses panel administrator. Middleware admin juga melakukan pemeriksaan status akun.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">04</span>
                    <div>
                        <strong>Logout Administrator</strong>
                        <p>Mengakhiri sesi administrator dan mencatat aktivitas logout melalui mekanisme Audit.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 06. Lokasi Fitur -->
        <div class="feature-group">
            <div class="group-title">06. Lokasi Fitur pada Panel Admin</div>
            <div class="feature-list">
                <div class="feature">
                    <span class="feature-no">01</span>
                    <div>
                        <strong>Menu Akun Admin</strong>
                        <p>Tersedia pada menu Pengaturan di sidebar panel administrator. Route utama: admin/admin-users.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">02</span>
                    <div>
                        <strong>Menu Log Audit</strong>
                        <p>Tersedia pada menu Pengaturan di sidebar panel administrator. Route utama: admin/audit-logs.</p>
                    </div>
                </div>
                <div class="feature">
                    <span class="feature-no">03</span>
                    <div>
                        <strong>Dashboard dan Fitur Admin Umum</strong>
                        <p>Super Admin tetap menggunakan dashboard dan seluruh modul administrasi umum yang tersedia dalam kelompok route admin sesuai hak aksesnya.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="doc-note">
        <strong>Catatan dokumentasi:</strong>
        Dokumentasi ini merangkum fitur khusus Super Admin yang teridentifikasi berdasarkan source code aplikasi Sprylo. Super Admin tetap menggunakan panel administrator yang sama dengan Admin, tetapi memperoleh akses tambahan untuk pengelolaan akun Admin dan Log Audit. Informasi ini merupakan dokumentasi berdasarkan kode, bukan bukti bahwa seluruh fungsi telah diuji secara langsung. Detail tampilan maupun perilaku fitur dapat berubah mengikuti pembaruan source code.
    </div>
</section>

            <section class="doc-panel" id="panel-email">
                <div class="panel-head">
                    <div>
                        <div class="eyebrow">Dokumentasi DOC-004</div>
                        <h3>Notifikasi Email</h3>
                        <p>Daftar Mailable yang ditemukan pada source code aplikasi Sprylo.</p>
                    </div><span class="count-pill">3 notifikasi</span>
                </div>
                <div class="feature-groups">
                    <div class="feature-group">
                        <div class="group-title">01. Konfirmasi Pesanan</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Pemicu</strong>
                                    <p>Checkout berhasil dan proses checkout memanggil OrderConfirmationMail.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Penerima</strong>
                                    <p>Alamat email pada data pesanan ($order-&gt;email).</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Template</strong>
                                    <p>resources/views/emails/order-confirmation.blade.php</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">04</span>
                                <div><strong>Referensi</strong>
                                    <p>app/Mail/OrderConfirmationMail.php dan CheckoutController.php.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">02. Pengingat Keranjang Ditinggalkan</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Pemicu</strong>
                                    <p>Admin menjalankan aksi pengingat pada data abandoned cart.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Penerima</strong>
                                    <p>Alamat email pada data abandoned cart ($abandonedCart-&gt;email).</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Template</strong>
                                    <p>resources/views/emails/abandoned-cart.blade.php</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">04</span>
                                <div><strong>Referensi</strong>
                                    <p>app/Mail/AbandonedCartMail.php dan Admin/AbandonedCartController.php.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">03. Voucher Diterbitkan</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Pemicu</strong>
                                    <p>VoucherIssuer menerbitkan voucher dan memanggil VoucherIssuedMail.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Penerima</strong>
                                    <p>Alamat email pelanggan yang diteruskan ke VoucherIssuer.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Template</strong>
                                    <p>resources/views/emails/voucher-issued.blade.php</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">04</span>
                                <div><strong>Referensi</strong>
                                    <p>app/Mail/VoucherIssuedMail.php dan app/Support/VoucherIssuer.php.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="doc-note"><strong>Hasil inventarisasi:</strong> Ditemukan tiga jenis Mailable pada source
                    code. Keberadaan kode pengiriman belum membuktikan bahwa email aktual telah berhasil diterima.</div>
            </section>

            <section class="doc-panel" id="panel-pengujian">
                <div class="panel-head">
                    <div>
                        <div class="eyebrow">Dokumentasi DOC-005</div>
                        <h3>Pengujian Notifikasi Email</h3>
                        <p>Skenario verifikasi pemicu, penerima, isi, dan hasil pengiriman email.</p>
                    </div><span class="count-pill">3 skenario</span>
                </div>
                <div class="feature-groups">
                    <div class="feature-group">
                        <div class="group-title">01. Konfirmasi Pesanan</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Langkah Pengujian</strong>
                                    <p>Lakukan checkout dengan alamat email uji dan selesaikan alur checkout.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Hasil yang Diharapkan</strong>
                                    <p>Email diterima pada mailbox uji. Nomor dan informasi pesanan sesuai.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Status</strong>
                                    <p>Belum diuji — isi setelah pengujian dan bukti tersedia.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">02. Pengingat Keranjang</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Langkah Pengujian</strong>
                                    <p>Siapkan abandoned cart akun uji, lalu jalankan aksi Remind dari panel admin.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Hasil yang Diharapkan</strong>
                                    <p>Email diterima; nama produk dan tautan pemulihan keranjang sesuai.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Status</strong>
                                    <p>Belum diuji — isi setelah pengujian dan bukti tersedia.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="feature-group">
                        <div class="group-title">03. Voucher Diterbitkan</div>
                        <div class="feature-list">
                            <div class="feature"><span class="feature-no">01</span>
                                <div><strong>Langkah Pengujian</strong>
                                    <p>Jalankan alur penerbitan voucher untuk pelanggan uji melalui fitur VoucherIssuer.
                                    </p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">02</span>
                                <div><strong>Hasil yang Diharapkan</strong>
                                    <p>Email diterima; kode voucher dan informasi yang ditampilkan sesuai.</p>
                                </div>
                            </div>
                            <div class="feature"><span class="feature-no">03</span>
                                <div><strong>Status</strong>
                                    <p>Belum diuji — isi setelah pengujian dan bukti tersedia.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="doc-note"><strong>Persiapan pengujian:</strong> Pastikan Apache dan MySQL berjalan, database
                    dapat diakses, serta konfigurasi MAIL_* menggunakan SMTP pengujian atau mailbox sandbox. Setelah
                    mengubah .env, jalankan php artisan config:clear. Jangan mencantumkan MAIL_PASSWORD, APP_KEY, token,
                    atau kredensial SMTP dalam dokumentasi.<br><br><strong>Format pencatatan:</strong> tanggal dan
                    waktu, fitur yang diuji, alamat mailbox uji (samarkan bila perlu), hasil berhasil/gagal, bukti
                    screenshot, dan catatan error.</div>
            </section>
        </div>
    </main>

    <section class="cta">
        <div class="cta-inner">
            <div>
                <h2>Memahami Sistem Sprylo?<br><span class="accent">Mulai dari Dokumentasinya.</span></h2>
                <p>Pelajari setiap fitur dan hak akses sistem Sprylo melalui dokumentasi yang telah disusun secara
                    terstruktur.</p>
            </div>
            <form class="cta-form"
                onsubmit="event.preventDefault(); alert('Terima kasih! Form newsletter ini perlu dihubungkan ke backend untuk menyimpan email.');">
                <input type="email" placeholder="Masukkan email Anda" aria-label="Email Anda" required><button
                    type="submit">Subscribe →</button></form>
        </div>
    </section>

    <footer id="kontak">
        <div class="container">
            <div class="footer-grid">
                <div><a href="#home" class="logo">SPRYLO<span>.</span></a>
                    <p>Pusat dokumentasi sistem Sprylo untuk memahami fitur, hak akses, dan informasi sistem.</p>
                </div>
                <div>
                    <h4>DOKUMENTASI</h4><a href="#dokumentasi" data-open="pelanggan">Fitur Pelanggan</a><a
                        href="#dokumentasi" data-open="admin">Fitur Admin</a><a href="#dokumentasi"
                        data-open="superadmin">Super Admin</a>
                </div>
                <div>
                    <h4>INFORMASI SISTEM</h4><a href="#dokumentasi" data-open="email">Notifikasi Email</a><a
                        href="#dokumentasi" data-open="pengujian">Pengujian Email</a><a href="#home">Kembali ke Atas
                        ↑</a>
                </div>
            </div>
            <div class="footer-bottom"><span>© {{ date('Y') }} Sprylo. Dokumentasi Sistem.</span><span>Pusat Panduan
                    Sistem Dokumentasi</span></div>
        </div>
    </footer>

    <script>
        const tabs = document.querySelectorAll('.doc-tab');
        const panels = document.querySelectorAll('.doc-panel');
        function openDocumentation(name, shouldScroll = true) {
            tabs.forEach(tab => tab.classList.toggle('active', tab.dataset.tab === name));
            panels.forEach(panel => panel.classList.toggle('active', panel.id === 'panel-' + name));
            if (shouldScroll) document.querySelector('#dokumentasi').scrollIntoView({ behavior: 'smooth' });
        }
        tabs.forEach(tab => tab.addEventListener('click', () => openDocumentation(tab.dataset.tab, false)));
        document.querySelectorAll('[data-open]').forEach(link => {
            link.addEventListener('click', () => { const name = link.dataset.open; if (name) openDocumentation(name, false); });
        });
        document.querySelector('#menuToggle').addEventListener('click', () => {
            document.querySelector('#navLinks').classList.toggle('open');
        });
        document.querySelectorAll('#navLinks a').forEach(link => {
            link.addEventListener('click', () => document.querySelector('#navLinks').classList.remove('open'));
        });
    </script>
</body>

</html>