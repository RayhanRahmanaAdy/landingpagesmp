@extends('layouts.app')

@section('content')

{{-- HEADER PROFIL MODERN --}}
<section class="profile-hero">
    <div class="profile-hero-overlay"></div>

    <div class="container">
        <div class="profile-hero-content text-center text-white">
            <h1 class="fw-bold">
                Profil SMP Negeri 2 Banyuwangi
            </h1>
            <p class="mt-2">
                Dari Masa ke Masa · Berprestasi & Bermoral
            </p>
            <small>
                📧 smp2.banyuwangi@gmail.com
            </small>
        </div>
    </div>
</section>

{{-- SEJARAH --}}
<section class="py-5">
    <div class="container">
        <div class="content-card">
            <h3 class="fw-bold text-primary-custom mb-3">Sejarah Sekolah</h3>
            <p>
                SMP Negeri 2 Banyuwangi didirikan pada tahun 1954. Pada awal berdirinya,
                sekolah ini bernama <strong>SMEP</strong> yang berlokasi di
                Jalan Jaksa Agung Suprapto No. 68 Banyuwangi.
            </p>
            <p>
                Berdasarkan SK Menteri Pendidikan dan Kebudayaan RI Nomor 30/U/1979,
                sekolah ini resmi menjadi <strong>SMP Negeri 2 Banyuwangi</strong>
                dan berpindah ke Jalan Ranggawuni No. 41.
            </p>
        </div>
    </div>
</section>


{{-- KEPALA SEKOLAH --}}
<section class="bg-light py-5">
    <div class="container">
        <div class="content-card">
            <h3 class="fw-bold text-primary-custom mb-4">
                Daftar Kepala Sekolah
            </h3>

            <ul class="timeline">
                <li><span>1976 – 1989</span> Rakidjan</li>
                <li><span>1989 – 1995</span> Kardjono</li>
                <li><span>1995 – 1998</span> R. Tri Anggadjali</li>
                <li><span>1998 – 2001</span> D. Ari Subroto</li>
                <li><span>2001 – 2002</span> Drs. Triyono Sulogo, M.M.</li>
                <li><span>2002 – 2006</span> Drs. Maslur, S.H., M.M.</li>
                <li><span>2006</span> Drs. Heri Rahmat (PLT)</li>
                <li><span>2006 – 2009</span> Dra. Susi Probowati, M.Pd.</li>
                <li><span>2009 – 2012</span> Drs. Subiyanto, M.Pd.</li>
                <li><span>2012 – 2014</span> Drs. Supriyadi, M.Pd.</li>
                <li><span>2014 – 2019</span> Subiyantoro, M.Pd.</li>
                <li class="fw-bold"><span>2020 – Sekarang</span> Dewi Astuti, M.Pd.</li>
            </ul>
        </div>
    </div>
</section>


{{-- DATA SEKOLAH --}}
<section class="py-5">
    <div class="container">
        <h3 class="fw-bold text-primary-custom mb-4">Data Sekolah</h3>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="info-box">Guru PNS<br><strong>31 Orang</strong></div>
            </div>
            <div class="col-md-3">
                <div class="info-box">Guru Tidak Tetap<br><strong>11 Orang</strong></div>
            </div>
            <div class="col-md-3">
                <div class="info-box">Tenaga TU PNS<br><strong>1 Orang</strong></div>
            </div>
            <div class="col-md-3">
                <div class="info-box">Jumlah Siswa<br><strong>±780</strong></div>
            </div>
        </div>
    </div>
</section>


{{-- VISI MISI --}}
<section class="bg-light py-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-6">
                <div class="content-card">
                    <h4 class="fw-bold text-primary-custom">Visi</h4>
                    <p class="mt-3"><strong>“Berprestasi dan Bermoral”</strong></p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="content-card">
                    <h4 class="fw-bold text-primary-custom">Misi</h4>
                    <ol class="mt-3">
                        <li>Pembelajaran aktif dan menyenangkan</li>
                        <li>Pengembangan bakat dan minat</li>
                        <li>Peningkatan disiplin dan karakter</li>
                        <li>Budaya sopan santun</li>
                        <li>Kegiatan keagamaan</li>
                    </ol>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- PROGRAM UNGGULAN --}}
<section class="py-5 program-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Keunggulan Sekolah</span>
            <h2 class="fw-bold text-primary-custom mt-2">
                Program Unggulan
            </h2>
        </div>

        <div class="row g-4">
            <!-- CARD 1 -->
            <div class="col-md-4">
                <div class="program-card">
                    <img src="{{ asset('images/ig6.jpeg') }}"
                         class="program-img"
                         alt="Pembelajaran Digital">

                    <div class="program-icon">
                        <i class="bi bi-laptop"></i>
                    </div>

                    <h5>Pembelajaran Digital</h5>
                    <p>
                        Pembelajaran berbasis internet dan multimedia
                        untuk meningkatkan literasi teknologi siswa.
                    </p>
                </div>
            </div>

            <!-- CARD 2 -->
            <div class="col-md-4">
                <div class="program-card">
                    <img src="{{ asset('images/ig1.jpeg') }}"
                         class="program-img"
                         alt="Pembelajaran Digital">

                    <div class="program-icon">
                        <i class="bi bi-laptop"></i>
                    </div>

                    <h5>Pembelajaran Digital</h5>
                    <p>
                        Pembelajaran berbasis internet dan multimedia
                        untuk meningkatkan literasi teknologi siswa.
                    </p>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="col-md-4">
                <div class="program-card">
                    <img src="{{ asset('images/ig2.jpeg') }}"
                         class="program-img"
                         alt="Pengayaan Prestasi">

                    <div class="program-icon">
                        <i class="bi bi-award"></i>
                    </div>

                    <h5>Pengayaan Prestasi</h5>
                    <p>
                        Program pendampingan khusus bagi siswa
                        berprestasi di bidang akademik dan non-akademik.
                    </p>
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
