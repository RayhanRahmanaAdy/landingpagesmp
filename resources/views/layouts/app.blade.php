<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SMP Negeri 2 Banyuwangi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        .hero {
            position: relative;
            min-height: 90vh;
            overflow: hidden;
        }

        /* FOTO UPACARA */
        .hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
        }

        /* OVERLAY GRADASI KIRI → KANAN */
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(0, 100, 80, 0.92) 0%,
                rgba(0, 120, 95, 0.85) 35%,
                rgba(180, 220, 210, 0.85) 65%,
                rgba(210, 235, 230, 0.95) 100%
            );
            z-index: 1;
        }

        /* CONTENT */
        .hero-content {
            position: relative;
            z-index: 2;
            min-height: 90vh;
            display: flex;
            align-items: center;
        }

        /* TEKS */
        .hero-text {
            padding-right: 40px;
        }

        /* FOTO SISWA */
        .hero-figure {
            display: flex;
            justify-content: flex-end;
        }

        .hero-img {
            max-height: 300px;
            background: none;
            padding: 0;
            border-radius: 0;
            box-shadow: none;
            filter: drop-shadow(0 20px 30px rgba(0,0,0,.35));
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .hero-overlay {
                background: linear-gradient(
                    to bottom,
                    rgba(0, 100, 80, 0.9),
                    rgba(0, 120, 95, 0.7)
                );
            }

            .hero-content {
                text-align: center;
            }

            .hero-img {
                margin-top: 30px;
                max-height: 320px;
            }
        }

        /* ===== PROFIL MODERN ===== */
        .section-badge {
            display: inline-block;
            padding: 6px 14px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary);
            background: rgba(31, 122, 77, 0.1);
            border-radius: 20px;
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1.3;
            color: #222;
        }

        /* image card modern */
        .image-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 35px rgba(0,0,0,.12);
            max-width: 400px;
            margin-left: auto;
        }

        .image-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }


        /* ===== VISI MISI MODERN ===== */
        .vm-card {
            background: #fff;
            border-radius: 20px;
            padding: 32px;
            height: 100%;
            box-shadow: 0 18px 35px rgba(0,0,0,.08);
            transition: all .3s ease;
            position: relative;
        }

        .vm-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 28px 50px rgba(0,0,0,.12);
        }

        .vm-icon {
            font-size: 2rem;
            display: inline-block;
            margin-bottom: 12px;
        }

        .vm-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 12px;
        }

        .vm-text {
            font-size: 1.05rem;
            color: #555;
            margin: 0;
        }

        .vm-list {
            padding-left: 0;
            list-style: none;
            margin: 0;
        }

        .vm-list li {
            position: relative;
            padding-left: 28px;
            margin-bottom: 12px;
            color: #555;
        }

        .vm-list li::before {
            content: "✔";
            position: absolute;
            left: 0;
            color: var(--primary);
            font-weight: bold;
        }

        .prestasi-card {
            background: #fff;
            padding: 40px 30px;
            border-radius: 22px;
            text-align: center;
            height: 100%;
            box-shadow: 0 18px 35px rgba(0,0,0,.08);
            transition: all .3s ease;
        }

        .prestasi-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 50px rgba(0,0,0,.12);
        }

        .prestasi-card h5 {
            margin-top: 20px;
            font-weight: 700;
            color: var(--primary);
        }

        .prestasi-card p {
            margin-top: 12px;
            color: #6c757d;
            font-size: .95rem;
        }

        .prestasi-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto;
            background: rgba(31,122,77,.1);
            color: var(--primary);
            font-size: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .contact-section {
            padding: 90px 0;
            background: linear-gradient(
                135deg,
                #1f7a4d,
                #155f3a
            );
        }

        .contact-card {
            background: #fff;
            max-width: 720px;
            margin: 0 auto;
            padding: 55px 40px;
            border-radius: 26px;
            box-shadow: 0 30px 60px rgba(0,0,0,.18);
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
            font-size: 1rem;
        }

        .contact-item {
            display: flex;
            justify-content: center;
            gap: 10px;
            font-weight: 500;
            color: #333;
        }

        .footer-section {
            background: #000;
            color: #fff;
            padding: 80px 0;
        }

        .footer-title {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .footer-subtitle {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .footer-text {
            color: #cfcfcf;
            font-size: 0.95rem;
            line-height: 1.7;
        }

        /* GOOGLE REVIEW */
        .google-review-card {
            background: #111;
            border-radius: 18px;
            padding: 30px;
        }

        .rating {
            font-size: 3rem;
            font-weight: 700;
            color: #ffb703;
        }

        .stars {
            color: #ffb703;
            font-size: 1.2rem;
        }

        .review-count {
            color: #aaa;
            font-size: 0.9rem;
        }

        .btn-review {
            background: #1a73e8;
            color: #fff;
            padding: 10px 22px;
            border-radius: 30px;
            font-size: 0.9rem;
        }

        .btn-review:hover {
            background: #155fc1;
            color: #fff;
        }

        /* INSTAGRAM */
        .instagram-box {
            background: #111;
            padding: 20px;
            border-radius: 18px;
        }

        .ig-header {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .ig-avatar {
            width: 50px;
            height: 50px;
            background: #198754;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .ig-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .ig-item {
            aspect-ratio: 1/1;
            background: #333;
            border-radius: 8px;
        }

        .ig-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .ig-item {
            width: 100%;
            height: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .ig-item:hover {
            transform: scale(1.05);
        }

        /* Profil */

        .profile-hero {
            position: relative;
            height: 480px;
            background-image: url('../images/gedung.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
        }

        .profile-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                120deg,
                rgba(31, 122, 77, 0.95),
                rgba(31, 122, 77, 0.55)
            );
        }

        .profile-hero-content {
            position: relative;
            z-index: 2;
            max-width: 720px;
            margin: auto;
        }

        .profile-hero h1 {
            font-size: 2.4rem;
        }

        .profile-hero p {
            opacity: 0.95;
            font-size: 1.05rem;
        }

        @media (max-width: 768px) {
            .profile-hero {
                min-height: 320px;
            }

            .profile-hero h1 {
                font-size: 1.8rem;
            }
        }

        .content-card {
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,.06);
        }

        .timeline {
            list-style: none;
            padding: 0;
        }

        .timeline li {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .timeline span {
            color: var(--primary);
            font-weight: 600;
            margin-right: 10px;
        }

        /* Program Unggulan */

        .program-section {
            background: #f8f9fa;
        }

        .program-card {
            background: #fff;
            border-radius: 22px;
            padding: 40px 30px 35px;
            text-align: center;
            box-shadow: 0 18px 40px rgba(0,0,0,.08);
            transition: all .35s ease;
            position: relative;
            overflow: hidden;
        }

        .program-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 28px 60px rgba(0,0,0,.12);
        }

        .program-img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 16px;
            margin-bottom: -40px;
        }

        .program-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), #3fb984);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: #fff;
            font-size: 26px;
            position: relative;
            z-index: 2;
        }

        .program-card h5 {
            font-weight: 600;
            margin-top: 10px;
        }

        .program-card p {
            color: #6c757d;
            font-size: .95rem;
            margin-top: 8px;
        }

        /* Berita */

        .section-title {
            border-left: 5px solid var(--primary);
            padding-left: 12px;
        }

        /* BERITA LIST */
        .news-list .news-item {
            background: #fff;
            padding: 20px;
            border-radius: 14px;
            margin-bottom: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
            transition: .3s;
        }

        .news-item:hover {
            transform: translateY(-4px);
        }

        .news-item h6 {
            font-weight: 700;
        }

        .news-item small {
            color: #888;
        }

        .news-item p {
            font-size: 14px;
            color: #555;
        }

        .news-item a {
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
        }

        /* INFO KEGIATAN */
        .info-list .info-item {
            display: flex;
            gap: 15px;
            background: #fff;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            transition: .3s;
        }

        .info-item:hover {
            transform: translateX(4px);
        }

        .info-item img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
        }

        .info-item h6 {
            margin-bottom: 4px;
            font-weight: 600;
        }

        .info-item small {
            color: #888;
        }

        /* show berita */

        .news-hero {
            position: relative;
            height: 480px;
            background: url('/images/berita1.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
        }

        .news-hero .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                rgba(0, 90, 50, 0.75),
                rgba(0, 0, 0, 0.75)
            );
        }

        .news-hero .container {
            position: relative;
            z-index: 1;
        }

        .news-meta {
            display: flex;
            gap: 20px;
            font-size: 14px;
            color: #6c757d;
        }

        .news-content p {
            line-height: 1.8;
            margin-bottom: 16px;
        }

        .news-content blockquote {
            border-left: 4px solid var(--primary);
            padding-left: 16px;
            font-style: italic;
            margin: 24px 0;
            color: #444;
        }

        .news-content blockquote span {
            display: block;
            margin-top: 8px;
            font-weight: 600;
            color: var(--primary);
        }

        /*Kontak*/

        .contact-hero {
            position: relative;
            height: 480px;
            background: url('/images/sekolah.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
        }

        .contact-hero .overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 100, 70, 0.75);
        }

        .contact-hero .container {
            position: relative;
            z-index: 2;
        }

        /*Card Kontak*/
        .contact-card {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
            transition: .3s;
        }

        .contact-card:hover {
            transform: translateY(-6px);
        }

        .contact-card i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 12px;
        }

        /*Maps Kontak*/

        .map-box iframe {
            width: 100%;
            height: 320px;
            border-radius: 16px;
            border: none;
        }

    </style>
</head>
<body>

{{-- TOP BAR --}}
<div class="bg-success text-white py-1 small">
    <div class="container d-flex justify-content-between">
        <span>📞  (0333) 424728</span>
        <span>SMP Negeri 2 Banyuwangi</span>
    </div>
</div>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <img src="{{ asset('images/logo.png') }}" width="45">
            <div>
                <strong class="text-success">SMP NEGERI 2 BANYUWANGI</strong><br>
                <small class="text-muted">Kec. Banyuwangi, Kabupaten Banyuwangi, Jawa Timur 68417</small>
            </div>
        </a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="/profil">Profil</a></li>
            <li class="nav-item"><a class="nav-link" href="/berita">Berita</a></li>
            <li class="nav-item"><a class="nav-link" href="/kontak">Kontak</a></li>
        </ul>
    </div>
</nav>

@yield('content')

{{-- FOOTER --}}
<footer class="bg-black text-white text-center py-4 mt-1">
    © {{ date('Y') }} SMP Negeri 2 Banyuwangi
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
