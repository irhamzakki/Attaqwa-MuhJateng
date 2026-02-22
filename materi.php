<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

$kajian = mysqli_query($koneksi, "
    SELECT id, nama_penceramah, judul_kajian, jenis_kajian, isi_ceramah, tanggal
    FROM kajian_masjid
    WHERE status='publish'
    ORDER BY tanggal DESC
    LIMIT 6
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Materi Kajian | Masjid Attaqwa</title>

<!-- Favicon -->
    <link href="img/logo-1.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">


<style>
/* ================= GLOBAL ================= */
body{
    background:#fff;
    font-family:"Segoe UI",system-ui,-apple-system,BlinkMacSystemFont,sans-serif;
    
}

/* ================= NAVBAR ================= */
/* ================= TOP BAR ================= */
.topbar{
    background:#0a1f44;
    color:#fff;
    font-size:13px;
    padding:6px 0;
}

.topbar-left span{
    margin-right:20px;
}

.topbar-left i{
    margin-right:5px;
    color:#00c3ff;
}

.topbar-right a{
    color:#fff;
    margin-left:10px;
    font-size:14px;
    transition:.3s;
}

.topbar-right a:hover{
    color:#00c3ff;
}

/* ================= MAIN NAVBAR ================= */
.main-navbar{
    background:linear-gradient(90deg,#0b3c5d,#0a4d78);
    padding:18px 0;
}

.navbar-brand{
    font-size:36px;
    font-weight:800;
    color:#fff !important;
    letter-spacing:1px;
}

.navbar-nav .nav-link{
    color:#fff !important;
    font-weight:500;
    margin-left:20px;
    position:relative;
}

.navbar-nav .nav-link:hover,
.navbar-nav .nav-link.active{
    color:#00c3ff !important;
}

/* underline effect */



/* ================= DROPDOWN ================= */
.dropdown-menu{
    border-radius:10px;
    border:0;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.dropdown-item:hover{
    background:#0b3c5d;
    color:#fff;
}

/* ================= LOGIN ================= */
.login-btn{
    border:1px solid #00c3ff;
    padding:6px 18px !important;
    border-radius:30px;
    margin-left:25px;
}

.login-btn:hover{
    background:#00c3ff;
    color:#0a1f44 !important;
}


/* ================= HEADER ================= */
.header-kajian{
    background:
        /* linear-gradient(rgba(13,110,253,.9), rgba(13,110,253,.9)), */
        url('tema/img/dalammasjid.png') center/cover no-repeat;
}

/* ================= CARD KAJIAN ================= */
.blog-item{
    height:100%;
    border-radius:16px;
    overflow:hidden;
    background:#fff;
    transition:.35s ease;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
}
.blog-item:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 45px rgba(0,0,0,.15);
}

.blog-img img{
    height:220px;
    object-fit:cover;
}

.badge-jenis{
    font-size:.75rem;
    letter-spacing:.4px;
}

/* ================= TEXT ================= */
.kajian-meta{
    font-size:.85rem;
    color:#6c757d;
}

/* ================= BUTTON ================= */
.btn-outline-primary{
    border-radius:50px;
}

/* ================= SIDEBAR ================= */
.sidebar .card{
    border:0;
    border-radius:16px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
}
</style>
</head>

<body>

<!-- TOP BAR -->
<div class="container-fluid bg-dark px-5 d-none d-lg-block">
        <div class="row gx-0">
            <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <small class="me-3 text-light"><i class="fa fa-map-marker-alt me-2"></i>Jl. Kedungmundu Raya No. 18 Semarang</small>
                    <small class="me-3 text-light"><i class="fa fa-phone-alt me-2"></i>+62 877 8421 5633</small>
                    <small class="text-light"><i class="fa fa-envelope-open me-2"></i>attaqwamuhjateng@gmail.com</small>
                </div>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                <a href="https://www.tiktok.com/@attaqwamuhjateng?_t=8gxlB7TVK1x&_r=1"
                target="_blank" rel="noopener noreferrer"
                class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2"
                aria-label="TikTok Masjid Attaqwa">
                    <i class="fab fa-tiktok"></i>
                </a>

                <a href=""
                target="_blank" rel="noopener noreferrer"
                class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2"
                aria-label="Facebook Masjid Attaqwa">
                    <i class="fab fa-facebook-f"></i>
                </a>

                <a href="https://www.instagram.com/attaqwamuhjateng"
                target="_blank" rel="noopener noreferrer"
                class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2"
                aria-label="Instagram Masjid Attaqwa">
                    <i class="fab fa-instagram"></i>
                </a>

                <a href="https://www.youtube.com/@at-taqwajatengofficial7400"
                target="_blank" rel="noopener noreferrer"
                class="btn btn-sm btn-outline-light btn-sm-square rounded-circle"
                aria-label="YouTube Masjid Attaqwa">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>

            </div>
        </div>
    </div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg main-navbar">
    <div class="container">
        <a class="navbar-brand" href="#">Masjid Attaqwa</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-center">
                <a href="index.php" class="nav-item nav-link active">Home</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <a href="service.php" class="nav-item nav-link">Layanan</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Kegiatan</a>
                        <div class="dropdown-menu m-0">
                            <a href="materi.php" class="dropdown-item">Materi Kajian</a>
                            <a href="detail.php" class="dropdown-item">Dokumentasi Kegiatan</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Lazizmu</a>
                        <div class="dropdown-menu">
                            <a href="zakat.php" class="dropdown-item">Zakat</a>
                            <a href="infaq.php" class="dropdown-item">Infaq</a>
                            <a href="#" class="dropdown-item">Sedekah</a>
                            <a href="#" class="dropdown-item">Wakaf</a>
                        </div>
                    </div>
            </ul>
        </div>
    </div>
</nav>


<!-- HEADER -->
<div class="container-fluid header-kajian py-5 mb-5">
    <div class="container text-center text-white py-5">
        <h1 class="display-5 fw-bold mb-2">Materi Kajian</h1>
        <p class="opacity-75 mb-0">
            Kumpulan kajian & khutbah Masjid Attaqwa
        </p>
    </div>
</div>

<!-- CONTENT -->
<div class="container mb-5">
    <div class="row g-5">

        <!-- LIST KAJIAN -->
        <div class="col-lg-8">
            <div class="row g-4">

            <?php while($row = mysqli_fetch_assoc($kajian)): ?>
                <div class="col-md-6">
                    <div class="blog-item">

                        <div class="blog-img position-relative">
                            <img src="tema/img/blog-1.jpg" class="img-fluid w-100" loading="lazy">
                            <span class="badge bg-primary badge-jenis position-absolute top-0 start-0 mt-3 px-3 py-2 rounded-end">
                                <?= htmlspecialchars($row['jenis_kajian']) ?>
                            </span>
                        </div>

                        <div class="p-4">
                            <div class="d-flex justify-content-between kajian-meta mb-2">
                                <span>
                                    <i class="fa fa-user me-1 text-primary"></i>
                                    <?= htmlspecialchars($row['nama_penceramah']) ?>
                                </span>
                                <span>
                                    <i class="fa fa-calendar me-1 text-primary"></i>
                                    <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                </span>
                            </div>

                            <h5 class="fw-semibold mb-3">
                                <?= htmlspecialchars($row['judul_kajian']) ?>
                            </h5>

                            <p class="text-muted mb-4">
                                <?= substr(strip_tags($row['isi_ceramah']),0,120) ?>...
                            </p>

                            <a href="../jsx/detail-kajian.php?id=<?= $row['id'] ?>"
                               class="btn btn-outline-primary btn-sm px-4">
                                Baca Selengkapnya
                                <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="col-lg-4 sidebar">

            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Cari Kajian</h6>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Judul / Penceramah">
                        <button class="btn btn-primary">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Kategori</h6>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item">Kajian Tafsir</li>
                        <li class="list-group-item">Kajian Hadits</li>
                        <li class="list-group-item">Fiqih & Ibadah</li>
                        <li class="list-group-item">Kajian Akbar</li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <img src="tema/img/dalammasjid.png" class="img-fluid rounded" loading="lazy">
            </div>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
