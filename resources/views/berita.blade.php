@extends('layouts.app')

@section('content')

<section class="py-5 bg-light">
    <div class="container">

        <div class="row g-4">

            {{-- BERITA TERBARU --}}
            <div class="col-lg-7">
                <h4 class="fw-bold mb-4 section-title">📰 Berita Terbaru</h4>

                <div class="news-list">

                    <div class="news-item">
                        <h6>Class Meeting SMPN 2 Banyuwangi 2025</h6>
                        <small>15–18 Desember 2025</small>
                        <p>
                            Kegiatan kompetisi antar kelas pasca sumatif
                            sebagai sarana refresing dan sportivitas siswa.
                        </p>
                        <a href="{{ route('berita.class-meeting') }}">Baca Selengkapnya →</a>
                    </div>

                    <div class="news-item">
                        <h6>CILUKBA: Cinta Lingkungan Bersih</h6>
                        <small>Program Adiwiyata</small>
                        <p>
                            Kegiatan rutin Jumat pagi untuk membangun
                            budaya bersih dan karakter peduli lingkungan.
                        </p>
                        <a href="{{ route('berita.cilukba') }}">Baca Selengkapnya →</a>
                    </div>

                </div>
            </div>

            {{-- INFO KEGIATAN --}}
            <div class="col-lg-5">
                <h4 class="fw-bold mb-4 section-title">📌 Info Kegiatan</h4>

                <div class="info-list">

                    <div class="info-item">
                        <img src="{{ asset('images/berita1.jpg') }}">
                        <div>
                            <h6>Class Meeting Hari Pertama</h6>
                            <small>15 Desember 2025</small>
                        </div>
                    </div>

                    <div class="info-item">
                        <img src="{{ asset('images/berita2.jpg') }}">
                        <div>
                            <h6>Kegiatan CILUKBA Jumat Pagi</h6>
                            <small>Program Rutin</small>
                        </div>
                    </div>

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
