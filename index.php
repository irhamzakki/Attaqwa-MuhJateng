<?php include 'navbar.php'; ?>
<style>
/* ===== HERO / CAROUSEL FIX ===== */
/* HERO SECTION */
.hero-carousel {
    position: relative;
}

.hero-img {
    height: 100vh;
    object-fit: cover;
}

/* Overlay gelap gradasi */
.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        rgba(0, 0, 0, 0.65),
        rgba(0, 0, 0, 0.45)
    );
    z-index: 1;
}

/* Konten */
.carousel-caption {
    z-index: 2;
}

.hero-content {
    max-width: 850px;
    padding: 20px;
}

/* Judul */
.hero-title {
    font-size: 3.5rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 20px;
}

/* Deskripsi */
.hero-desc {
    font-size: 1.15rem;
    color: #f1f1f1;
    line-height: 1.8;
}

/* Tombol */
.btn-lg {
    border-radius: 50px;
    padding: 12px 30px;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-3px);
}

/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.2rem;
    }
    .hero-desc {
        font-size: 1rem;
    }
}


/* Hilangkan scroll horizontal & area abu */
html, body {
    width: 100%;
    overflow-x: hidden;
}
.testimonial-wrapper {
    position: relative;
}

.testimonial-scroll {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 10px 50px;
}

.testimonial-scroll::-webkit-scrollbar {
    display: none;
}

.testimonial-card {
    min-width: 320px;
    background: #f8f9fa;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: 0.4s ease;
}

.testimonial-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(13,110,253,0.25);
}

.testimonial-img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
}

/* Rating */
.rating {
    color: #f4c430;
    font-size: 18px;
}

/* Arrow */
.nav-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: #0d6efd;
    color: white;
    border: none;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    cursor: pointer;
    z-index: 10;
    transition: 0.3s;
    opacity: 0.85;
}

.nav-arrow:hover {
    background: #084298;
    transform: translateY(-50%) scale(1.1);
}

.nav-arrow.left {
    left: 0;
}

.nav-arrow.right {
    right: 0;
}
/* Jadwal Sholat */
.jadwal-table th {
    font-weight: 600;
    padding: 14px;
}

.jadwal-table td {
    padding: 14px;
    font-weight: 500;
    background: #f9fbff;
    border-bottom: 1px solid #eaeaea;
}

/* Highlight waktu utama */
.jadwal-table td:nth-child(2),
.jadwal-table td:nth-child(4),
.jadwal-table td:nth-child(6) {
    font-weight: 700;
    color: #0d6efd;
}

/* Hover row */
.jadwal-table tbody tr:hover {
    background: #eef4ff;
    transition: 0.3s;
}

/* Responsive */
@media (max-width: 768px) {
    .jadwal-table th,
    .jadwal-table td {
        font-size: 13px;
        padding: 10px;
    }
}


</style>
<div class="container-fluid px-0">
    <div id="header-carousel" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel" data-bs-interval="6000">

        <div class="carousel-inner">

            <!-- Slide 1 -->
            <div class="carousel-item active">
                <img class="img-fluid w-100 hero-img" src="img/masjid-6.jpg" alt="Masjid Attaqwa">
                <div class="hero-overlay"></div>

                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center text-center">
                    <div class="hero-content">
                        <span class="badge bg-warning text-dark mb-3 animated fadeInDown">
                            Masjid Muhammadiyah Jawa Tengah
                        </span>

                        <h1 class="hero-title animated zoomIn">
                            Visi Masjid Attaqwa
                        </h1>

                        <p class="hero-desc animated fadeInUp">
                            Menjadi pusat dakwah, ibadah, pendidikan, dan kebudayaan Islam
                            yang ramah, inklusif, dan mencerahkan umat sesuai nilai Muhammadiyah.
                        </p>

                        <div class="d-flex gap-3 justify-content-center mt-4 flex-wrap">
                            <!-- <a href="#profil" class="btn btn-primary btn-lg animated slideInLeft">
                                <i class="bi bi-book-half me-2"></i> Profil Masjid
                            </a>
                            <a href="materi.php" class="btn btn-outline-light btn-lg animated slideInRight">
                                <i class="bi bi-calendar-event me-2"></i> Agenda Kegiatan
                            </a> -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <img class="img-fluid w-100 hero-img" src="img/about-img1.jpg" alt="Kegiatan Masjid">
                <div class="hero-overlay"></div>

                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center text-center">
                    <div class="hero-content">
                        <span class="badge bg-success mb-3 animated fadeInDown">
                            Bersama Memakmurkan Masjid
                        </span>

                        <h1 class="hero-title animated zoomIn">
                            Masjid untuk Semua Generasi
                        </h1>

                        <p class="hero-desc animated fadeInUp">
                            Dari kajian rutin, kegiatan remaja masjid, hingga pelayanan sosial
                            untuk jamaah anak-anak, dewasa, dan lansia.
                        </p>

                        <div class="d-flex gap-3 justify-content-center mt-4 flex-wrap">
                            <!-- <a href="#remaja" class="btn btn-success btn-lg animated slideInLeft">
                                <i class="bi bi-people-fill me-2"></i> Remaja Masjid
                            </a>
                            <a href="contact.php" class="btn btn-outline-light btn-lg animated slideInRight">
                                <i class="bi bi-envelope me-2"></i> Hubungi Kami
                            </a> -->
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Navigation -->
        <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>

    <!-- Navbar & Carousel End -->


    <!-- Full Screen Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content" style="background: rgba(9, 30, 62, .7);">
                <div class="modal-header border-0">
                    <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center justify-content-center">
                    <div class="input-group" style="max-width: 600px;">
                        <input type="text" class="form-control bg-transparent border-primary p-3" placeholder="Type search keyword">
                        <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Full Screen Search End -->


    <!-- Facts Start -->
<div class="container-fluid facts py-5 pt-lg-0">
    <div class="container py-5 pt-lg-0">
        <div class="row gx-0">

            <!-- Jamaah -->
            <div class="col-lg-4 wow zoomIn" data-wow-delay="0.1s">
                <div class="bg-primary shadow d-flex align-items-center justify-content-center p-4" style="height:150px;">
                    <div class="bg-white d-flex align-items-center justify-content-center rounded" style="width:60px;height:60px;">
                        <i class="fa fa-users text-primary"></i>
                    </div>
                    <div class="ps-4">
                        <h5 class="text-white mb-0">Jamaah Setiap Hari</h5>
                        <h1 class="text-white mb-0 counter" data-target="1000">0</h1>
                    </div>
                </div>
            </div>

            <!-- Kegiatan -->
            <div class="col-lg-4 wow zoomIn" data-wow-delay="0.3s">
                <div class="bg-light shadow d-flex align-items-center justify-content-center p-4" style="height:150px;">
                    <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width:60px;height:60px;">
                        <i class="fa fa-check text-white"></i>
                    </div>
                    <div class="ps-4">
                        <h5 class="text-primary mb-0">Kegiatan Harian</h5>
                        <h1 class="mb-0 counter" data-target="12">0</h1>
                    </div>
                </div>
            </div>

            <!-- Penghargaan -->
            <div class="col-lg-4 wow zoomIn" data-wow-delay="0.6s">
                <div class="bg-primary shadow d-flex align-items-center justify-content-center p-4" style="height:150px;">
                    <div class="bg-white d-flex align-items-center justify-content-center rounded" style="width:60px;height:60px;">
                        <i class="fa fa-award text-primary"></i>
                    </div>
                    <div class="ps-4">
                        <h5 class="text-white mb-0">Penghargaan</h5>
                        <h1 class="text-white mb-0 counter" data-target="5">0</h1>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Facts End -->
    <!-- About Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="section-title position-relative pb-3 mb-5">
                        <h5 class="fw-bold text-primary text-uppercase">Tentang Kami</h5>
                        <h1 class="mb-0">Masjid Attaqwa Muhammdaiyah Jawa tengah</h1>
                    </div>
                    <p class="mb-4">Masjid adalah tempat ibadah umat Islam yang digunakan untuk melaksanakan salat, mengaji, serta berbagai kegiatan keagamaan lainnya. Kata "masjid" berasal dari bahasa Arab "sajada" yang berarti sujud, 
                        menunjukkan fungsinya sebagai tempat bersujud kepada Allah.</p>
                    <div class="row g-0 mb-3">
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.2s">
                            <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>Award Winning</h5>
                            <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>Professional Staff</h5>
                        </div>
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.4s">
                            <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>24/7 Support</h5>
                            <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>Fair Prices</h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Hubungi Kami</h5>
                            <h4 class="text-primary mb-0">+62 877 8421 5633</h4>
                        </div>
                    </div>
                    <a href="contact.php" class="btn btn-primary py-3 px-5 mt-3 wow zoomIn" data-wow-delay="0.9s">Lebih Lanjut</a>
                </div>
                <div class="col-lg-5" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="img/masjid-6.jpg" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Features Start -->
   <div class="container-fluid py-5 feature-masjid">
  <div class="container">
    <div class="section-title position-relative pb-3 mb-5 text-center">
      <h5 class="fw-bold text-gradient text-uppercase">Bidang Pelayanan Masjid</h5>
      <h1 class="mb-3">Niat karena Allah,<br>Istiqamah untuk Umat</h1>
      <p class="text-muted">
        Masjid At-Taqwa sebagai pusat ibadah, pengembangan umat, dan pemberdayaan masyarakat
      </p>
    </div>

    <div class="row g-5 align-items-center">

      <!-- LEFT -->
      <div class="col-lg-4">

        <!-- 1. Pelayanan Peribadatan -->
        <div class="feature-card">
          <div class="icon"><i class="fa fa-mosque"></i></div>
          <h4>Pelayanan Peribadatan</h4>
          <p>
            Menyelenggarakan ibadah wajib dan sunnah secara tertib, khusyuk,
            serta didukung fasilitas masjid yang bersih dan nyaman.
          </p>
        </div>

        <!-- 2. Pengembangan Intelektual -->
        <div class="feature-card mt-4">
          <div class="icon"><i class="fa fa-book-open"></i></div>
          <h4>Pengembangan Intelektual</h4>
          <p>
            Kajian keislaman, pendidikan Al-Qur’an, serta penguatan wawasan
            keilmuan untuk seluruh lapisan jamaah.
          </p>
        </div>

        <!-- 3. Pelayanan Sosial -->
        <div class="feature-card mt-4">
          <div class="icon"><i class="fa fa-hands-helping"></i></div>
          <h4>Pelayanan Sosial</h4>
          <p>
            Penyaluran zakat, infak, dan sedekah serta kegiatan sosial
            sebagai wujud kepedulian terhadap sesama.
          </p>
        </div>
      </div>

      <!-- CENTER IMAGE -->
      <div class="col-lg-4 text-center">
        <div class="image-glow">
          <img src="img/masjid-6.jpg" class="img-fluid rounded" alt="Masjid At-Taqwa">
        </div>
      </div>

      <!-- RIGHT -->
      <div class="col-lg-4">

        <!-- 4. Pemberdayaan Masyarakat -->
        <div class="feature-card">
          <div class="icon"><i class="fa fa-users"></i></div>
          <h4>Pemberdayaan Masyarakat</h4>
          <p>
            Program peningkatan kapasitas dan kemandirian ekonomi jamaah
            melalui kegiatan produktif dan edukatif.
          </p>
        </div>

        <!-- 5. Pemberdayaan Kewanitaan & Kesehatan -->
        <div class="feature-card mt-4">
          <div class="icon"><i class="fa fa-heartbeat"></i></div>
          <h4>Kewanitaan & Kesehatan</h4>
          <p>
            Pembinaan muslimah serta edukasi kesehatan keluarga
            untuk mewujudkan umat yang sehat dan berakhlak.
          </p>
        </div>

        <!-- 6 & 7. Remaja, Seni & Budaya -->
        <div class="feature-card mt-4">
          <div class="icon"><i class="fa fa-music"></i></div>
          <h4>Remaja, Seni & Budaya</h4>
          <p>
            Pembinaan remaja masjid serta pengembangan seni dan budaya Islami
            sebagai sarana dakwah yang kreatif dan positif.
          </p>
        </div>

      </div>
    </div>

    <!-- COUNTER -->
<div class="row text-center mt-5">
      <div class="col-md-4 counter-box">
        <h2 data-count="1200">500+</h2>
        <p>Jamaah Aktif</p>
      </div>
      <div class="col-md-4 counter-box">
        <h2 data-count="85">20+</h2>
        <p>Kegiatan Islami</p>
      </div>
      <div class="col-md-4 counter-box">
        <h2 data-count="24">24/7</h2>
        <p>Layanan Jam</p>
      </div>
    </div>
  </div>
</div>
</div>

    <!-- Features Start -->


    <!-- Service Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">

        <!-- SECTION TITLE -->
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 700px;">
            <h5 class="fw-bold text-primary text-uppercase">Tujuan Masjid</h5>
            <h1 class="mb-0">Masjid At-Taqwa sebagai Pusat Keunggulan Umat</h1>
            <p class="text-muted mt-3">
                Tujuan penyelenggaraan Masjid At-Taqwa diarahkan untuk membangun peradaban
                umat yang berlandaskan nilai keislaman dan kemajuan.
            </p>
        </div>

        <!-- CONTENT -->
        <div class="row g-5">

            <!-- TUJUAN 1 -->
            <div class="col-lg-6 col-md-6 wow zoomIn" data-wow-delay="0.2s">
                <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center h-100 p-4">
                    <div class="service-icon mb-3">
                        <i class="fa fa-mosque text-white"></i>
                    </div>
                    <h4 class="mb-3">Pusat Layanan Peribadatan Unggul</h4>
                    <p class="m-0">
                        Terwujudnya masjid yang unggul sebagai pusat layanan peribadatan
                        yang sesuai dengan Himpunan Keputusan Tarjih Muhammadiyah (HPTM).
                    </p>
                </div>
            </div>

            <!-- TUJUAN 2 -->
            <div class="col-lg-6 col-md-6 wow zoomIn" data-wow-delay="0.4s">
                <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center h-100 p-4">
                    <div class="service-icon mb-3">
                        <i class="fa fa-shield-alt text-white"></i>
                    </div>
                    <h4 class="mb-3">Aman & Nyaman bagi Jamaah</h4>
                    <p class="m-0">
                        Terwujudnya masjid yang memberikan rasa aman dan nyaman bagi jamaah
                        dalam melaksanakan ibadah serta aktivitas muamalah.
                    </p>
                </div>
            </div>

            <!-- TUJUAN 3 -->
            <div class="col-lg-6 col-md-6 wow zoomIn" data-wow-delay="0.6s">
                <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center h-100 p-4">
                    <div class="service-icon mb-3">
                        <i class="fa fa-cogs text-white"></i>
                    </div>
                    <h4 class="mb-3">Tata Kelola Masjid Modern</h4>
                    <p class="m-0">
                        Terwujudnya tata kelola masjid yang unggul, profesional, dan modern
                        sebagai pusat gerakan dakwah dan dakwah jamaah.
                    </p>
                </div>
            </div>

            <!-- TUJUAN 4 -->
            <div class="col-lg-6 col-md-6 wow zoomIn" data-wow-delay="0.8s">
                <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center h-100 p-4">
                    <div class="service-icon mb-3">
                        <i class="fa fa-university text-white"></i>
                    </div>
                    <h4 class="mb-3">Pusat Keunggulan Berbasis Kampus</h4>
                    <p class="m-0">
                        Terwujudnya program kegiatan masjid berbasis kampus sebagai pusat
                        keunggulan dan percontohan nasional dalam membangun peradaban umat.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

    <!-- Service End -->


    <!-- zakat infaq wakaf -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">

        <!-- SECTION TITLE -->
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 650px;">
            <h5 class="fw-bold text-primary text-uppercase">ZISWAF</h5>
            <h1 class="mb-0">Zakat, Infaq & Wakaf</h1>
            <p class="text-muted mt-3">
                Mari tunaikan ZISWAF melalui Masjid At-Taqwa sebagai wujud kepedulian
                dan kontribusi nyata untuk kemaslahatan umat.
            </p>
        </div>

        <div class="row g-4 align-items-center">

            <!-- ZAKAT -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.2s">
                <div class="bg-light rounded shadow h-100">
                    <div class="border-bottom py-4 px-5 text-center">
                        <div class="mb-3">
                            <i class="fa fa-hand-holding-usd fa-2x text-primary"></i>
                        </div>
                        <h4 class="text-primary mb-1">Zakat</h4>
                        <small class="text-muted">
                            Kewajiban bagi setiap muslim yang mampu untuk membersihkan harta dan jiwa.
                        </small>
                    </div>
                    <div class="p-5 pt-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Zakat Fitrah</span><i class="fa fa-check text-primary"></i>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Zakat Maal</span><i class="fa fa-check text-primary"></i>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Penyaluran Tepat Sasaran</span><i class="fa fa-check text-primary"></i>
                        </div>
                        <a href="zakat.php" class="btn btn-primary w-100 py-2 mt-3">
                            Tunaikan Zakat
                        </a>
                    </div>
                </div>
            </div>

            <!-- INFAQ (HIGHLIGHT) -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.4s">
                <div class="bg-white rounded shadow-lg h-100 border border-primary position-relative">
                    <div class="border-bottom py-4 px-5 text-center">
                        <div class="mb-3">
                            <i class="fa fa-donate fa-2x text-primary"></i>
                        </div>
                        <h4 class="text-primary mb-1">Infaq</h4>
                        <small class="text-muted">
                            Sedekah sukarela untuk mendukung kegiatan masjid dan sosial kemasyarakatan.
                        </small>
                    </div>
                    <div class="p-5 pt-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Infaq Harian</span><i class="fa fa-check text-primary"></i>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Infaq Sosial & Kemanusiaan</span><i class="fa fa-check text-primary"></i>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Dukungan Program Masjid</span><i class="fa fa-check text-primary"></i>
                        </div>
                        <a href="infaq.php" class="btn btn-primary w-100 py-2 mt-3">
                            Salurkan Infaq
                        </a>
                    </div>
                </div>
            </div>

            <!-- WAKAF -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                <div class="bg-light rounded shadow h-100">
                    <div class="border-bottom py-4 px-5 text-center">
                        <div class="mb-3">
                            <i class="fa fa-mosque fa-2x text-primary"></i>
                        </div>
                        <h4 class="text-primary mb-1">Wakaf</h4>
                        <small class="text-muted">
                            Amal jariyah yang pahalanya terus mengalir untuk kemanfaatan umat.
                        </small>
                    </div>
                    <div class="p-5 pt-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Wakaf Al-Qur’an</span><i class="fa fa-check text-primary"></i>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Wakaf Pembangunan Masjid</span><i class="fa fa-check text-primary"></i>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Wakaf Sarana & Prasarana</span><i class="fa fa-check text-primary"></i>
                        </div>
                        <a href="Wakaf.php" class="btn btn-primary w-100 py-2 mt-3">
                            Berwakaf Sekarang
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

    <!-- Pricing Plan End -->


    <!-- Quote Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="section-title position-relative pb-3 mb-5">
                    <h5 class="fw-bold text-primary text-uppercase">Jendela Aspirasi</h5>
                    <h1 class="mb-0">Saran & Masukan Jamaah untuk Kemajuan Masjid</h1>
                </div>

                <div class="row gx-3">
                    <div class="col-sm-6 wow zoomIn" data-wow-delay="0.2s">
                        <h5 class="mb-4">
                            <i class="fa fa-reply text-primary me-3"></i>
                            Tanggapan Maksimal 1x24 Jam
                        </h5>
                    </div>
                    <div class="col-sm-6 wow zoomIn" data-wow-delay="0.4s">
                        <h5 class="mb-4">
                            <i class="fa fa-phone-alt text-primary me-3"></i>
                            Layanan Jamaah Setiap Hari
                        </h5>
                    </div>
                </div>

                <p class="mb-4">
                    Kami membuka ruang aspirasi bagi seluruh jamaah untuk menyampaikan saran,
                    kritik membangun, maupun pesan kebaikan. Setiap masukan akan kami terima
                    dengan amanah sebagai upaya meningkatkan pelayanan dan kemakmuran masjid.
                </p>

                <div class="d-flex align-items-center mt-2 wow zoomIn" data-wow-delay="0.6s">
                    <div class="bg-primary d-flex align-items-center justify-content-center rounded"
                         style="width: 60px; height: 60px;">
                        <i class="fa fa-phone-alt text-white"></i>
                    </div>
                    <div class="ps-4">
                        <h5 class="mb-2">Hubungi Takmir Masjid</h5>
                        <h4 class="text-primary mb-0">+62 877 8421 5633</h4>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="bg-primary rounded h-100 d-flex align-items-center p-5 wow zoomIn"
                     data-wow-delay="0.9s">
                    <form action="jsx/simpan_aspirasi.php" method="POST">
                        <div class="row g-3">
                            <div class="col-xl-12">
                                <input type="text" name="nama_jamaah"
                                    class="form-control bg-light border-0"
                                    placeholder="Nama Jamaah" required>
                            </div>

                            <div class="col-12">
                                <input type="text" name="kontak"
                                    class="form-control bg-light border-0"
                                    placeholder="Email / WhatsApp Aktif" required>
                            </div>

                            <div class="col-12">
                                <select name="jenis_aspirasi"
                                        class="form-select bg-light border-0" required>
                                    <option value="">Pilih Jenis Aspirasi</option>
                                    <option value="saran">Saran & Masukan</option>
                                    <option value="kritik">Kritik Membangun</option>
                                    <option value="layanan">Pelayanan Masjid</option>
                                    <option value="kegiatan">Kegiatan & Program</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <textarea name="pesan"
                                        class="form-control bg-light border-0"
                                        rows="3"
                                        placeholder="Tuliskan pesan atau aspirasi Anda"
                                        required></textarea>
                            </div>

                            <div class="col-12">
                                <button class="btn btn-dark w-100 py-3" type="submit">
                                    Kirim Aspirasi
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

    <!-- Quote End -->


    <!-- Testimonial Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">

        <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" style="max-width: 600px;">
            <h5 class="fw-bold text-primary text-uppercase">Testimoni Jamaah</h5>
            <h1 class="mb-0">Apa Kata Jamaah tentang Pelayanan Masjid</h1>
        </div>

        <!-- Wrapper -->
        <div class="testimonial-wrapper position-relative">

            <!-- Arrow Left -->
            <button class="nav-arrow left" onclick="scrollTestimonial(-1)">
                <i class="fa fa-chevron-left"></i>
            </button>
            <?php
            include 'config/koneksi.php';

            $aspirasi = mysqli_query($koneksi, "
                SELECT nama_jamaah, jenis_aspirasi, pesan, created_at
                FROM jendela_aspirasi
                ORDER BY created_at DESC
                LIMIT 6
            ");
            ?>
            <!-- Scroll Area -->
           <div class="testimonial-scroll" id="testimonialScroll">
            <?php while($row = mysqli_fetch_assoc($aspirasi)): ?>
            <div class="testimonial-card">

                <div class="d-flex align-items-center mb-2">
                    <!-- Avatar otomatis (tanpa upload foto) -->
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['nama_jamaah']) ?>&background=0D6EFD&color=fff"
                        class="testimonial-img">

                    <div class="ps-3">
                        <h5 class="mb-0 text-primary">
                            <?= htmlspecialchars($row['nama_jamaah']) ?>
                        </h5>
                        <small>
                            <?= ucfirst($row['jenis_aspirasi']) ?>
                        </small>
                    </div>
                </div>

                <!-- Rating dummy (biar estetik) -->
                <div class="rating mb-2">
                    ★★★★★
                </div>

                <p>
                    <?= nl2br(htmlspecialchars($row['pesan'])) ?>
                </p>

            </div>
            <?php endwhile; ?>

        </div>


            <!-- Arrow Right -->
            <button class="nav-arrow right" onclick="scrollTestimonial(1)">
                <i class="fa fa-chevron-right"></i>
            </button>

        </div>
    </div>
</div>


    <!-- Testimonial End -->


    <!-- Team Start -->
    <!-- <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="fw-bold text-primary text-uppercase">Pengurus Masjid</h5>
            <h1 class="mb-0">Takmir Amanah dalam Melayani Jamaah</h1>
        </div>

        <div class="row g-5">
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                <div class="team-item bg-light rounded overflow-hidden">
                    <div class="team-img position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="img/nurohim.png" alt="">
                        <div class="team-social">
                            <a class="btn btn-lg btn-primary btn-lg-square rounded" href="#"><i class="fab fa-facebook-f fw-normal"></i></a>
                            <a class="btn btn-lg btn-primary btn-lg-square rounded" href="#"><i class="fab fa-instagram fw-normal"></i></a>
                            <a class="btn btn-lg btn-primary btn-lg-square rounded" href="#"><i class="fab fa-whatsapp fw-normal"></i></a>
                        </div>
                    </div>
                    <div class="text-center py-4">
                        <h4 class="text-primary">H. Nurohim, S.Pd</h4>
                        <p class="text-uppercase m-0">Ketua Takmir</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                <div class="team-item bg-light rounded overflow-hidden">
                    <div class="team-img position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="img/muzakki.jpg" alt="">
                        <div class="team-social">
                            <a class="btn btn-lg btn-primary btn-lg-square rounded" href="#"><i class="fab fa-facebook-f fw-normal"></i></a>
                            <a class="btn btn-lg btn-primary btn-lg-square rounded" href="#"><i class="fab fa-instagram fw-normal"></i></a>
                            <a class="btn btn-lg btn-primary btn-lg-square rounded" href="#"><i class="fab fa-whatsapp fw-normal"></i></a>
                        </div>
                    </div>
                    <div class="text-center py-4">
                        <h4 class="text-primary">Ustadz Abdul Karim</h4>
                        <p class="text-uppercase m-0">Bidang Dakwah & Kajian</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.9s">
                <div class="team-item bg-light rounded overflow-hidden">
                    <div class="team-img position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="img/riski.png" alt="">
                        <div class="team-social">
                            <a class="btn btn-lg btn-primary btn-lg-square rounded" href="#"><i class="fab fa-facebook-f fw-normal"></i></a>
                            <a class="btn btn-lg btn-primary btn-lg-square rounded" href="#"><i class="fab fa-instagram fw-normal"></i></a>
                            <a class="btn btn-lg btn-primary btn-lg-square rounded" href="#"><i class="fab fa-whatsapp fw-normal"></i></a>
                        </div>
                    </div>
                    <div class="text-center py-4">
                        <h4 class="text-primary">Muhammad Rizki</h4>
                        <p class="text-uppercase m-0">Bidang Sosial & ZISWAF</p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div> -->

    <!-- Team End -->


    <!-- Blog Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="fw-bold text-primary text-uppercase">Artikel & Kegiatan</h5>
            <h1 class="mb-0">Informasi, Kajian, dan Aktivitas Masjid</h1>
        </div>

        <div class="owl-carousel blog-carousel wow fadeInUp" data-wow-delay="0.3s">

<?php
$q = mysqli_query($koneksi,"
    SELECT id, judul_kajian, jenis_kajian, nama_penceramah, isi_ceramah, tanggal 
    FROM kajian_masjid 
    WHERE status='publish'
    ORDER BY tanggal DESC
    LIMIT 6
");

while($row = mysqli_fetch_assoc($q)):
?>
    <div class="blog-item bg-light rounded overflow-hidden mx-3">
        <div class="blog-img position-relative overflow-hidden">
            <img class="img-fluid" src="img/blog-1.jpg" alt="">
            <span class="position-absolute top-0 start-0 bg-primary text-white rounded-end mt-4 py-2 px-4">
                <?= $row['jenis_kajian'] ?>
            </span>
        </div>

        <div class="p-4">
            <div class="d-flex mb-3 small text-muted">
                <span class="me-3">
                    <i class="far fa-user text-primary me-1"></i>
                    <?= $row['nama_penceramah'] ?>
                </span>
                <span>
                    <i class="far fa-calendar-alt text-primary me-1"></i>
                    <?= date('d M Y', strtotime($row['tanggal'])) ?>
                </span>
            </div>

            <h5 class="mb-3"><?= $row['judul_kajian'] ?></h5>

            <p>
                <?= substr(strip_tags($row['isi_ceramah']), 0, 90) ?>...
            </p>

            <a class="text-uppercase fw-semibold"
               href="detail-kajian.php?id=<?= $row['id'] ?>">
               Baca Selengkapnya <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
<?php endwhile; ?>

</div>

    </div>
</div>

                <div class="container py-5">

    <!-- Judul -->
    <div class="text-center mx-auto pb-4 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 520px;">
        <h1 class="mb-2 fw-bold text-primary">
            <i class="fa fa-mosque me-2"></i> Jadwal Sholat
        </h1>
        <p class="text-muted">
            Jadwal sholat harian wilayah Semarang dan sekitarnya
        </p>
    </div>

    <!-- Tanggal -->
    <div class="text-center mb-4 wow fadeInUp" data-wow-delay="0.2s">
        <span class="badge bg-light text-dark shadow-sm px-4 py-2 rounded-pill me-2">
            <i class="fa fa-calendar-alt text-primary me-1"></i>
            <span class="tanggal-hari"></span>
        </span>
        <span class="badge bg-primary shadow px-4 py-2 rounded-pill tanggal-hijriah"></span>
    </div>

    <!-- Card Jadwal -->
    <div class="card shadow-lg border-0 rounded-4 wow fadeInUp" data-wow-delay="0.3s">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-borderless align-middle text-center mb-0 jadwal-table">
                    <thead>
                        <tr class="bg-primary text-white">
                            <th>Kota</th>
                            <th>Subuh</th>
                            <th>Terbit</th>
                            <th>Dzuhur</th>
                            <th>Ashar</th>
                            <th>Maghrib</th>
                            <th>Isya</th>
                            <th>Qiamulail</th>
                        </tr>
                    </thead>
                    <tbody id="jadwal-sholat">
                        <!-- Diisi oleh JS -->
                         <script>
        function getNamaHari(indeks) {
            const hari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
            return hari[indeks];
        }

        // Mendapatkan tanggal hari ini
        const today = new Date();
        const namaHari = getNamaHari(today.getDay());
        const tanggalMasehi = today.toLocaleDateString("id-ID", {
            day: "numeric",
            month: "long",
            year: "numeric"
        });

        document.querySelector(".tanggal-hari").innerHTML = `${namaHari}, ${tanggalMasehi}`;

        fetch("https://api.aladhan.com/v1/gToH?date=" + today.getDate() + "-" + (today.getMonth() + 1) + "-" + today.getFullYear())
            .then(response => response.json())
            .then(data => {
                const hijriDate = `${data.data.hijri.day} ${data.data.hijri.month.en}, ${data.data.hijri.year} Hijriah`;
                document.querySelector(".tanggal-hijriah").innerHTML = hijriDate;
            })
            .catch(error => console.error("Gagal mengambil tanggal Hijriah:", error));

        const jadwal = [
            { kota: "Semarang", subuh: "04:38", terbit: "05:47", dzuhur: "11:56", ashar: "15:03", maghrib: "18:06", isya: "19:16", qiamulail: "01:09" }
        ];

        const tbody = document.getElementById('jadwal-sholat');
        jadwal.forEach((item) => {
            let row = `<tr>
                <td><a href="#" class="text-primary text-decoration-none">${item.kota}</a></td>
                <td>${item.subuh}</td>
                <td>${item.terbit}</td>
                <td>${item.dzuhur}</td>
                <td>${item.ashar}</td>
                <td>${item.maghrib}</td>
                <td>${item.isya}</td>
                <td>${item.qiamulail}</td>
            </tr>`;
            tbody.innerHTML += row;
        });
    </script>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>


    <!-- Blog Start -->


    <!-- Vendor Start -->
    <!-- <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5 mb-5">
            <div class="bg-white">
                <div class="owl-carousel vendor-carousel">
                    <img src="img/vendor-1.jpg" alt="">
                    <img src="img/vendor-2.jpg" alt="">
                    <img src="img/vendor-3.jpg" alt="">
                    <img src="img/vendor-4.jpg" alt="">
                    <img src="img/vendor-5.jpg" alt="">
                    <img src="img/vendor-6.jpg" alt="">
                    <img src="img/vendor-7.jpg" alt="">
                    <img src="img/vendor-8.jpg" alt="">
                    <img src="img/vendor-9.jpg" alt="">
                </div>
            </div>
        </div>
    </div> -->
    <!-- Vendor End -->
<?php include 'footer.php'; ?>


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <!-- Initialize Blog Carousel -->
    <script>
    $('.blog-carousel').owlCarousel({
        loop: true,
        margin: 30,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 4000,
        smartSpeed: 800,
        responsive:{
            0:{ items:1 },
            768:{ items:2 },
            992:{ items:3 }
        }
    });
    </script>
        <!-- Counter Up Animation -->
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const counters = document.querySelectorAll(".counter");

        const animateCounter = (counter) => {
            const target = +counter.getAttribute("data-target");
            const speed = 200; // makin kecil makin cepat

            const update = () => {
                const current = +counter.innerText;
                const increment = Math.ceil(target / speed);

                if (current < target) {
                    counter.innerText = current + increment;
                    setTimeout(update, 20);
                } else {
                    counter.innerText = target;
                }
            };
            update();
        };

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => observer.observe(counter));
    });
    </script>
    <script>
const container = document.getElementById('testimonialScroll');
let autoSlideInterval;
let isHover = false;

function scrollTestimonial(direction) {
    const card = container.querySelector('.testimonial-card');
    if (!card) return;

    const cardWidth = card.offsetWidth + 20;
    container.scrollLeft += direction * cardWidth;
}

// AUTO SLIDE
function startAutoSlide() {
    autoSlideInterval = setInterval(() => {
        if (isHover) return;

        const card = container.querySelector('.testimonial-card');
        if (!card) return;

        const cardWidth = card.offsetWidth + 20;

        // Jika sudah mentok kanan → balik ke awal
        if (container.scrollLeft + container.offsetWidth >= container.scrollWidth - cardWidth) {
            container.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            container.scrollLeft += cardWidth;
        }
    }, 4000); // 4 detik
}

// STOP AUTO SLIDE
function stopAutoSlide() {
    clearInterval(autoSlideInterval);
}

// PAUSE SAAT HOVER
container.addEventListener('mouseenter', () => isHover = true);
container.addEventListener('mouseleave', () => isHover = false);

// START
startAutoSlide();
</script>



</body>

</html>