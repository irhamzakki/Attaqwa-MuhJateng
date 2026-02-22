<?php include 'navbar.php'; ?>

        <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
            <div class="row py-5">
                <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                    <h1 class="display-4 text-white animated zoomIn">Dokumentasi Kegiatan Masjid</h1>
                    <a href="" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">Dokumentasi Kegiatan</a>
                    <p class="text-white mt-3">
                        Rekam jejak aktivitas ibadah, dakwah, dan sosial Masjid At-Taqwa
                    </p>
                </div>
            </div>
        </div>
    <!-- Navbar End -->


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


    <!-- Blog Start -->
    <div class="container-fluid py-5 wow fadeInUp">
        <div class="container">

            <div class="section-title text-center mb-5">
                <h5 class="fw-bold text-primary text-uppercase">Dokumentasi</h5>
                <h1 class="mb-0">Kegiatan Masjid At-Taqwa</h1>
            </div>

            <div class="row g-4">

                <!-- Dokumentasi Item -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="img/kajian.jpg" class="card-img-top" alt="Kajian Rutin">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Kajian Rutin Jumat Malam</h5>
                            <p class="card-text small text-muted">
                                Kajian keislaman rutin membahas aqidah, fiqih, dan akhlak
                                bersama jamaah Masjid At-Taqwa.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Dokumentasi Item -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="tema/img/dalammasjid.png" class="card-img-top" alt="TPA & Tahfidz">
                        <div class="card-body">
                            <h5 class="card-title text-primary">TPA & Tahfidz Al-Qur’an</h5>
                            <p class="card-text small text-muted">
                                Kegiatan pembinaan baca tulis dan hafalan Al-Qur’an
                                untuk anak-anak dan remaja.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Dokumentasi Item -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="tema/img/baginasi.jpg" class="card-img-top" alt="Santunan Sosial">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Santunan Sosial</h5>
                            <p class="card-text small text-muted">
                                Penyaluran bantuan dan santunan kepada yatim dan dhuafa
                                sebagai wujud kepedulian sosial.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Dokumentasi Item -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="tema/img/hero-bg1.jpg" class="card-img-top" alt="ZISWAF">
                        <div class="card-body">
                            <h5 class="card-title text-primary">ZISWAF</h5>
                            <p class="card-text small text-muted">
                                Dokumentasi kegiatan pengelolaan zakat, infak,
                                sedekah, dan wakaf secara amanah.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tambahkan item sesuai kebutuhan -->
            </div>

        </div>
    </div>

    <!-- Blog End -->


    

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
</body>
<style>
    .card img {
    height: 230px;
    object-fit: cover;
}

.card {
    border-radius: 16px;
    transition: .35s ease;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 40px rgba(0,0,0,.12);
}

</style>
</html>