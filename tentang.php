<?php 
if (file_exists('menu.php')) {
    include 'menu.php'; 
} 
?> <!-- Include Header -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Masjid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .content {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            padding: 20px;
            margin: 20px;
        }
        .content img {
            width: 250px;
            height: 250px;
            object-fit: cover;
        }
        .content .text {
            flex: 1;
            padding: 20px;
        }
        h2 {
            font-weight: bold;
            color: #343a40;
        }
        p {
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        
        <div class="content flex-row-reverse">
            <img src="tema/img/dalammasjid.png" alt="gambar">
            <div class="text">
                <h2>Sejarah Masjid</h2>
                <p>Muhammadiyah didirikan oleh <b>K.H. Ahmad Dahlan</b> pada 18 November 1912 di Kauman, Yogyakarta, dengan tujuan memurnikan ajaran Islam dari praktik mistik dan mendorong modernisasi pendidikan Islam
                Pendirian masjid pertama: Masjid-masjid mulai didirikan oleh Muhammadiyah sebagai pusat dakwah dan kegiatan organisasi, selaras dengan visi pendirinya
                Contoh awal: Salah satu contoh masjid yang didirikan di awal masa Muhammadiyah adalah Masjid Taqwa di Padang, yang didirikan pada tahun 1957
                </p>

            </div>
        </div>

        <div class="content">
            <img src="tema/img/sampingmasjid.jpg" alt="gambar">
            <div class="text">
                <h2>Profil Masjid</h2>
                <p>Masjid adalah tempat ibadah umat Islam yang digunakan untuk melaksanakan salat, mengaji, serta berbagai kegiatan keagamaan lainnya. Kata "masjid" berasal dari bahasa Arab "sajada" yang berarti sujud, menunjukkan fungsinya sebagai tempat bersujud kepada Allah.
                    Tentu, berikut adalah tiga paragraf yang menjelaskan profil masjid sesuai dengan permintaan Anda.

Masjid, sebagai rumah ibadah utama bagi umat Islam, memiliki peran sentral yang jauh melampaui fungsi utamanya sebagai tempat untuk menunaikan salat. Secara fundamental, masjid adalah ruang sakral di mana jamaah dapat beribadah, berdoa, dan mencari ketenangan spiritual. Arsitekturnya yang khas dan suasana yang khusyuk menjadikannya simbol kehadiran Islam serta pusat kegiatan komunal. Namun, esensi sebuah masjid tidak hanya terletak pada bangunannya, melainkan pada bagaimana ia mampu menjadi jantung komunitas yang hidup, mengikat para jamaahnya dalam ikatan keimanan dan persaudaraan yang kuat.

Sebagai pusat kegiatan keagamaan, masjid menjadi wadah bagi jamaah untuk menghidupkan syiar Islam secara kolektif. Kegiatan rutin seperti salat lima waktu berjamaah, salat Jumat, hingga perayaan hari besar Islam seperti Idul Fitri dan Idul Adha diselenggarakan secara teratur. Selama bulan Ramadan, masjid semakin semarak dengan salat tarawih, tadarus Al-Qur'an, dan kegiatan buka puasa bersama. Selain itu, masjid juga sering menjadi pusat pengelolaan dan distribusi zakat, infak, serta sedekah, yang berfungsi untuk membantu kaum duafa dan memperkuat solidaritas sosial di antara masyarakat. Semua aktivitas ini tidak hanya memperdalam keimanan individu, tetapi juga mempererat tali silaturahmi dan ukhuwah Islamiyah.

Lebih dari sekadar tempat ibadah, masjid modern telah berevolusi menjadi sarana pembelajaran yang komprehensif, baik untuk ilmu keagamaan maupun ilmu duniawi. Di bidang keagamaan, masjid menyelenggarakan Taman Pendidikan Al-Qur'an (TPA/TPQ) bagi anak-anak, serta majelis taklim dan kajian rutin bagi orang dewasa yang membahas tafsir, hadis, dan fikih. Di sisi lain, masjid juga membuka pintunya untuk pembelajaran duniawi yang relevan dengan kebutuhan zaman, seperti seminar kewirausahaan, pelatihan keterampilan digital, kursus bahasa, hingga layanan konsultasi keluarga. Dengan demikian, masjid berfungsi sebagai pusat pengembangan sumber daya manusia yang integral, mencetak generasi yang tidak hanya kuat secara spiritual, tetapi juga cerdas, berdaya saing, dan siap berkontribusi positif bagi masyarakat luas.
                </p>
            </div>
        </div>

        <div class="content flex-row-reverse">
            <img src="tema/img/dalammasjid.png" alt="gambar">
            <div class="text">
                <h2>Sejarah Masjid</h2>
                <p>Masjid adalah tempat ibadah umat Islam yang digunakan untuk melaksanakan salat, mengaji, serta berbagai kegiatan keagamaan lainnya. Kata "masjid" berasal dari bahasa Arab "sajada" yang berarti sujud, menunjukkan fungsinya sebagai tempat bersujud kepada Allah.</p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

    <?php include "bawah.php"; ?>