@extends('layouts.app')

@section('content')
<section class="hero">
    <!-- BACKGROUND FOTO GEDUNG -->
    <img src="{{ asset('images/sekolah.jpg') }}" class="hero-bg" alt="Kegiatan SMP Negeri 2 Banyuwangi">

    <!-- OVERLAY -->
    <div class="hero-overlay"></div>

    <!-- CONTENT -->
    <div class="container hero-content">
        <div class="row align-items-center">

            <!-- TEXT -->
            <div class="col-lg-6 text-white">
                <h1 class="fw-bold">
                    Mencetak Generasi<br>
                    <span class="text-warning">Berprestasi & Bermoral</span>
                </h1>
                <p class="mt-3">
                    SMP Negeri 2 Banyuwangi berkomitmen membangun
                    pendidikan berkualitas sejak 1954.
                </p>
            </div>

            <!-- FOTO SISWA -->
            <div class="col-lg-6 text-end">
                <img src="{{ asset('images/siswa.png') }}" class="hero-img img-fluid" alt="Siswa SMPN 2 Banyuwangi">
            </div>

        </div>
    </div>
</section>

{{-- PROFIL SINGKAT --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- TEXT -->
            <div class="col-md-6">
                
                    <span class="section-badge">Profil Sekolah</span>
                    <h2 class="section-title mt-3">
                        SMP Negeri 2 Banyuwangi
                    </h2>

                    <p class="mt-3 text-muted">
                        SMP Negeri 2 Banyuwangi merupakan sekolah yang berdiri sejak tahun 1954
                        dan terus berkembang menjadi lembaga pendidikan yang berprestasi,
                        berkarakter, serta berwawasan lingkungan.
                    </p>

                    <div class="d-flex gap-3 mt-4">
                        <a href="/profil" class="btn btn-outline-success px-4">
                            Selengkapnya
                        </a>
                        <a href="/berita" class="btn btn-outline-success px-4">
                            Berita Terbaru
                        </a>
                    </div>
                
            </div>

            <!-- IMAGE CARD -->
            <div class="col-md-6">
                <div class="image-card">
                    <img src="{{ asset('images/gedung.jpg') }}" alt="Gedung SMPN 2 Banyuwangi">
                </div>
            </div>

        </div>
    </div>
</section>

{{-- VISI MISI --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">

            <!-- VISI -->
            <div class="col-md-6">
                <div class="vm-card">
                   
                    <h3 class="vm-title">Visi</h3>
                    <p class="vm-text">
                        Berprestasi dan Bermoral.
                    </p>
                </div>
            </div>

            <!-- MISI -->
            <div class="col-md-6">
                <div class="vm-card">
                    <h3 class="vm-title">Misi</h3>
                    <ul class="vm-list">
                        <li>Pembelajaran aktif, kreatif, dan menyenangkan</li>
                        <li>Pembinaan olahraga dan seni sesuai bakat siswa</li>
                        <li>Menanamkan disiplin dan sopan santun</li>
                        <li>Aktif dalam kegiatan keagamaan</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- PRESTASI --}}
<section class="py-5 bg-light">
    <div class="container">

        <!-- HEADER -->
        <div class="text-center mb-5">
            <span class="section-badge">Prestasi Sekolah</span>
            <h2 class="section-title mt-2">
                Prestasi Unggulan
            </h2>
            <p class="text-muted mt-2">
                Berbagai pencapaian akademik dan non-akademik yang membanggakan
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- CARD -->
            <div class="col-md-4">
                <div class="prestasi-card">
                    <div class="prestasi-icon">
                        🏆
                    </div>
                    <h5>Olahraga</h5>
                    <p>
                        Juara Nasional dan Provinsi pada cabang
                        Pencak Silat, Karate, Basket, dan Judo.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="prestasi-card">
                    <div class="prestasi-icon">
                        🎓
                    </div>
                    <h5>Akademik</h5>
                    <p>
                        Medali Emas Kompetisi IPA tingkat Nasional
                        serta peningkatan peringkat OSN Provinsi.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="prestasi-card">
                    <div class="prestasi-icon">
                        🎭
                    </div>
                    <h5>Seni & Budaya</h5>
                    <p>
                        Juara FLS2N, Drum Band, Musik Tradisi,
                        dan Sastra Daerah.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

{{-- KONTAK --}}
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
