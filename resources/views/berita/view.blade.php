@extends('layouts.app')

@section('content')

<!-- CILUKBA -->
<!-- HERO BERITA -->
<section class="news-hero" style="background-image: url('/images/berita2.jpg')">
    <div class="overlay"></div>
    <div class="container text-white text-center">
        <h1 class="fw-bold">
            CILUKBA: Cinta Lingkungan Bersih Keadiwiyataan
        </h1>
        <p class="mt-2">
            Program Adiwiyata • SMP Negeri 2 Banyuwangi
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-8">

                <!-- META -->
                <div class="news-meta mb-3">
                    <span>🗓 Setiap Jumat</span>
                    <span>✍ Admin SMPN 2 Banyuwangi</span>
                    <span>🏫 Program Sekolah</span>
                </div>

                <!-- KONTEN -->
                <div class="news-content">

                    <p>
                        SMP Negeri 2 Banyuwangi secara konsisten melaksanakan
                        kegiatan kerja bakti bertajuk
                        <strong>CILUKBA (Cinta Lingkungan Bersih Keadiwiyataan)</strong>
                        setiap hari Jumat pagi.
                    </p>

                    <p>
                        Kegiatan ini bertujuan untuk membangun budaya bersih,
                        menanamkan kepedulian terhadap lingkungan, serta
                        membentuk karakter positif bagi seluruh warga sekolah.
                        Agenda CILUKBA dilaksanakan selama kurang lebih
                        30 menit sebelum kegiatan belajar mengajar dimulai.
                    </p>

                    <p>
                        Kepala SMP Negeri 2 Banyuwangi,
                        <strong>Dewi Astuti, M.Pd</strong>, menjelaskan bahwa
                        CILUKBA merupakan inovasi sekolah dalam mendukung
                        Program Adiwiyata yang telah diraih pada
                        tingkat Provinsi Jawa Timur.
                    </p>

                    <blockquote>
                        “Melalui CILUKBA, kami ingin membiasakan siswa
                        menjaga kebersihan sebagai bagian dari karakter,
                        bukan sekadar kewajiban.”
                        <span>— Dewi Astuti, M.Pd</span>
                    </blockquote>

                    <p>
                        Setiap pekan, kegiatan CILUKBA memiliki variasi aktivitas.
                        Pada pekan pertama, siswa membersihkan ruang kelas,
                        halaman sekolah, dan kamar mandi. Kegiatan ini
                        dimonitor langsung oleh tim Adiwiyata internal sekolah.
                    </p>

                    <p>
                        Dengan pelaksanaan rutin dan terorganisir,
                        SMP Negeri 2 Banyuwangi menargetkan
                        pencapaian <strong>Sekolah Adiwiyata Tingkat Nasional</strong>
                        pada tahun-tahun mendatang.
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