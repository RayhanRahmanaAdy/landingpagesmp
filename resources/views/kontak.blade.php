@extends('layouts.app')

@section('content')

<!-- Header Hero -->
<section class="contact-hero">
    <div class="overlay"></div>
    <div class="container text-center text-white">
        <h1 class="fw-bold">Hubungi Kami</h1>
        <p class="mt-2">
            SMP Negeri 2 Banyuwangi
        </p>
    </div>
</section>

<!-- Card Kontak -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 text-center">

            <div class="col-md-4">
                <div class="contact-card">
                    <i class="bi bi-geo-alt"></i>
                    <h6>Alamat</h6>
                    <p>
                        Jl. Ranggawuni No. 41<br>
                        Banyuwangi
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <i class="bi bi-envelope"></i>
                    <h6>Email</h6>
                    <p>smp2.banyuwangi@gmail.com</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <i class="bi bi-telephone"></i>
                    <h6>Telepon</h6>
                    <p>(0333) 2821229</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Maps -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">

            <!-- MAP -->
            <div class="col-md-6">
                <div class="map-box">
                    <iframe
                        src="https://www.google.com/maps?q=SMP%20Negeri%202%20Banyuwangi&output=embed"
                        loading="lazy">
                    </iframe>
                </div>
            </div>

            <!-- FORM -->
            <div class="col-md-6">
                <h4 class="fw-bold text-primary-custom mb-3">
                    Kirim Pesan
                </h4>

                <form>
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Nama">
                    </div>

                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Email">
                    </div>

                    <div class="mb-3">
                        <textarea class="form-control" rows="4" placeholder="Pesan"></textarea>
                    </div>

                    <button class="btn btn-success px-4">
                        Kirim Pesan
                    </button>
                </form>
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