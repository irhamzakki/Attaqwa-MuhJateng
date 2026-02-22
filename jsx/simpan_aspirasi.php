<?php
include '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil & bersihkan data
    $nama   = htmlspecialchars(trim($_POST['nama_jamaah']));
    $kontak = htmlspecialchars(trim($_POST['kontak']));
    $jenis  = $_POST['jenis_aspirasi'];
    $pesan  = htmlspecialchars(trim($_POST['pesan']));

    // Validasi sederhana
    if (empty($nama) || empty($kontak) || empty($jenis) || empty($pesan)) {
        echo "<script>
            alert('Semua field wajib diisi!');
            window.history.back();
        </script>";
        exit;
    }

    // Query aman (Prepared Statement)
    $stmt = $koneksi->prepare("
        INSERT INTO jendela_aspirasi 
        (nama_jamaah, kontak, jenis_aspirasi, pesan)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("ssss", $nama, $kontak, $jenis, $pesan);

    if ($stmt->execute()) {
        echo "<script>
            alert('Terima kasih 🙏 Aspirasi Anda berhasil dikirim.');
            window.location.href = '../index.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menyimpan aspirasi!');
            window.history.back();
        </script>";
    }

    $stmt->close();
    $koneksi->close();
} else {
    header("Location: ../index.php");
}
?>
