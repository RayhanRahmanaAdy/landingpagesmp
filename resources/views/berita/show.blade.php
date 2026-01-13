@extends('layouts.app')

@section('content')

<!-- CLASS MEETING  -->
<!-- HERO BERITA -->
<section class="news-hero">
    <div class="overlay"></div>
    <div class="container text-white text-center">
        <h1 class="fw-bold">
            Class Meeting SMP Negeri 2 Banyuwangi 2025
        </h1>
        <p class="mt-2">
            15 - 18 Desember 2025 • Kegiatan Sekolah
        </p>
    </div>
</section>

<!-- ISI BERITA -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-8">

                <!-- META -->
                <div class="news-meta mb-3">
                    <span>🗓 15 Desember 2025</span>
                    <span>✍ Admin SMPN 2 Banyuwangi</span>
                </div>

                <!-- KONTEN -->
                <div class="news-content">
                    <p>
                        Class Meeting merupakan kegiatan kompetisi di lingkungan sekolah
                        yang dilaksanakan setelah kegiatan sumatif. Kegiatan ini menjadi
                        sarana refresing sekaligus penyaluran bakat dan minat siswa.
                    </p>

                    <p>
                        SMP Negeri 2 Banyuwangi melaksanakan class meeting mulai
                        Senin, 15 Desember 2025 hingga Kamis, 18 Desember 2025
                        dengan mata lomba Corona Ball, Estafet Campuran,
                        dan Basket 3x3.
                    </p>

                    <blockquote>
                        “Kegiatan ini menekankan kerja sama dan sportivitas tanpa
                        membedakan gender maupun latar belakang siswa.”
                        <span>— Dewi Astuti, M.Pd</span>
                    </blockquote>

                    <p>
                        Melalui kegiatan ini diharapkan tumbuh kebersamaan,
                        karakter positif, dan semangat kompetisi sehat
                        antar siswa SMP Negeri 2 Banyuwangi.
                    </p>
                </div>

                <!-- BACK -->
                <div class="mt-5">
                    <a href="/berita" class="btn btn-outline-success">
                        ← Kembali ke Berita
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>

{{-- CTA --}}
<section class="footer-section">
    <div class="container">
        <div class="row g-5">

            <!-- TENTANG KAMI -->
            <div class="col-md-4">
                <h5 class="footer-title">Tentang Kami</h5>
                <p class="footer-text">
                    SMP Negeri 2 Banyuwangi merupakan sekolah unggulan yang
                    berkomitmen dalam membentuk peserta didik yang berprestasi,
                    berkarakter, dan berwawasan lingkungan.
                </p>

                <h6 class="footer-subtitle mt-4">Hubungi Kami</h6>
                <p class="footer-text mb-1">
                    WhatsApp<br>
                    <strong>+62 812-3456-7890</strong>
                </p>
                <p class="footer-text">
                    (Jam operasional 07:00 – 15:00, Senin – Jumat)
                </p>

                <p class="footer-text mt-3">
                    Telepon<br>
                    <strong>(0333) 123456</strong>
                </p>
            </div>

            <!-- GOOGLE REVIEW -->
            <div class="col-md-4 text-center">
                <h5 class="footer-title">Google Review</h5>

                <div class="google-review-card mt-3">
                    <h3 class="rating">5.0</h3>
                    <div class="stars">★★★★★</div>
                    <p class="review-count">Berdasarkan 120 ulasan</p>

                    <a href="#" class="btn btn-review mt-3">
                        Review Kami di Google
                    </a>
                </div>
            </div>

            <!-- INSTAGRAM -->
            <div class="col-md-4">
                <h5 class="footer-title">Kami di Instagram</h5>

                <div class="instagram-box mt-3">
                    <div class="ig-header">
                        <img src="{{ asset('images/logo.png') }}" width="45">
                        <div>
                            <strong>@smpn_2banyuwangi</strong>
                            <p class="mb-0 small">Informasi & kegiatan sekolah</p>
                        </div>
                    </div>

                    <div class="ig-grid mt-3">
                        <img src="{{ asset('images/ig1.jpeg') }}" class="ig-item" alt="Instagram 1">
                        <img src="{{ asset('images/ig2.jpeg') }}" class="ig-item" alt="Instagram 2">
                        <img src="{{ asset('images/ig3.jpeg') }}" class="ig-item" alt="Instagram 3">
                        <img src="{{ asset('images/ig4.jpeg') }}" class="ig-item" alt="Instagram 4">
                        <img src="{{ asset('images/ig5.jpeg') }}" class="ig-item" alt="Instagram 5">
                        <img src="{{ asset('images/ig6.jpeg') }}" class="ig-item" alt="Instagram 6">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
