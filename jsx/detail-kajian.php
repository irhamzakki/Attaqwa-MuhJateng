<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/koneksi.php';


$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<div class='container py-5 text-center'>
            <h4 class='text-danger'>ID kajian tidak ditemukan.</h4>
          </div>";
    include '../footer.php';
    exit;
}

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM kajian_masjid 
     WHERE id = '$id' AND status = 'publish' 
     LIMIT 1"
);

$kajian = mysqli_fetch_assoc($data);

if (!$kajian) {
    echo "<div class='container py-5 text-center'>
            <h4 class='text-danger'>Data kajian tidak tersedia.</h4>
          </div>";
    include '../footer.php';
    exit;
}
?>
<style>
/* ===============================
   GLOBAL DETAIL KAJIAN STYLE
================================= */

body {
    background-color: #f8f9fa;
    font-family: "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;

    padding: 25px 25px 40px 25px;
    margin: 10px;
    text-align: center ;
}
.section {
    margin-bottom: 40px;
    background-attachment: fixed;
    background-color: #0d6efd;
    scroll-behavior: smooth;
    border-radius: 50px;   
}

/* Card utama */
.card {
    background: #ffffff;
    border-radius: 1.25rem;
}

/* Badge kategori */
.badge {
    font-size: 0.85rem;
    font-weight: 500;
    letter-spacing: 0.6px;
    border-radius: 50px;
}

/* Judul kajian */
.card h1 {
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    line-height: 1.3;
    color: #1f2d3d;
}

/* Metadata */
.card .text-muted {
    font-size: 0.9rem;
}

/* Gambar */
.card img {
    max-height: 420px;
    object-fit: cover;
}

/* ===============================
   ISI KAJIAN (INTI)
================================= */
.content-kajian {
    font-size: 1.5rem;
    line-height: 1.95;
    color: #2f2f2f;
    font-family: "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
}

/* Paragraf */
.content-kajian p {
    margin-bottom: 1.25rem;
    text-align: justify;
}

/* Heading di dalam isi */
.content-kajian h2,
.content-kajian h3,
.content-kajian h4 {
    margin-top: 2.2rem;
    margin-bottom: 1rem;
    font-weight: 600;
    color: #0d6efd;
}

/* List */
.content-kajian ul,
.content-kajian ol {
    margin-left: 1.2rem;
    margin-bottom: 1.2rem;
}

/* Kutipan ayat / hadits */
.content-kajian blockquote {
    background: #f1f6ff;
    border-left: 4px solid #0d6efd;
    padding: 1rem 1.25rem;
    margin: 1.5rem 0;
    font-style: italic;
    border-radius: 0.5rem;
}

/* HR */
hr {
    border-top: 1px solid #e2e6ea;
}

/* Tombol */
.btn-outline-primary {
    font-size: 0.95rem;
    padding: 0.6rem 1.8rem;
}

/* ===============================
   RESPONSIVE (HP & LANSIA)
================================= */
@media (max-width: 768px) {
    .content-kajian {
        font-size: 1rem;
        line-height: 1.85;
    }

    .card h1 {
        font-size: 1.6rem;
    }
}

</style>


<!-- =======================
     DETAIL KAJIAN START
======================== -->
<section class="">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">

                <!-- HEADER -->
                <div class="mb-4 text-center">
                    <span class="badge bg-primary px-3 py-2 mb-3">
                        <?= htmlspecialchars($kajian['jenis_kajian']); ?>
                    </span>

                    <h1 class="fw-bold mb-3">
                        <?= htmlspecialchars($kajian['judul_kajian']); ?>
                    </h1>

                    <div class="text-muted small">
                        <i class="fa fa-user me-1"></i>
                        <?= htmlspecialchars($kajian['nama_penceramah']); ?>
                        <span class="mx-2">•</span>
                        <i class="fa fa-calendar me-1"></i>
                        <?= date('d F Y', strtotime($kajian['tanggal'])); ?>
                    </div>
                </div>

                <!-- GAMBAR -->
                <div class="mb-4">
                    <img src="../../img/blog-1.jpg" 
                         class="img-fluid rounded-4 w-100" 
                         alt="Kajian Masjid At-Taqwa">
                </div>

                <!-- ISI KAJIAN -->
                <div class="content-kajian">
                    <?= nl2br(htmlspecialchars($kajian['isi_ceramah'])); ?>
                </div>

                <hr class="my-5">

                <!-- FOOTER ACTION -->
                <div class="text-center">
                    <a href="../materi.php" class="btn btn-outline-primary rounded-pill px-5">
                        <i class="fa fa-arrow-left me-2"></i>Kembali ke Materi Kajian
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>
</section>
<!-- =======================
     DETAIL KAJIAN END
======================== -->


