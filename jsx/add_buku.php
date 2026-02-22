<?php
include 'header.php';
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $id_buku     = $_POST['id_buku'];
    $judul_buku  = $_POST['judul_buku'];
    $pengarang   = $_POST['pengarang'];
    $penerbit    = $_POST['penerbit'];
    $th_terbit   = $_POST['th_terbit'];

    // File upload
    $file_buku   = $_FILES['file_buku']['name'];
    $tmp_file    = $_FILES['file_buku']['tmp_name'];
    $folder      = "uploads/";

    if (!empty($file_buku)) {
        $ext = pathinfo($file_buku, PATHINFO_EXTENSION);
        $nama_baru = "buku_" . time() . "." . $ext;
        move_uploaded_file($tmp_file, $folder . $nama_baru);
    } else {
        $nama_baru = ""; // kalau tidak upload file
    }

    $query = $koneksi->query("INSERT INTO tb_buku (id_buku, judul_buku, pengarang, penerbit, th_terbit, file_buku) 
                               VALUES ('$id_buku','$judul_buku','$pengarang','$penerbit','$th_terbit','$nama_baru')");

    if ($query) {
        echo "<script>alert('Data berhasil disimpan'); window.location='index.php?page=MyApp/data_buku';</script>";
    } else {
        echo "<script>alert('Data gagal disimpan');</script>";
    }
}
?>

<section class="content-header">
    <h1 class="text-center mb-4">
        <i class="fa fa-plus text-success"></i> Tambah Data Buku
    </h1>
</section>

<section class="content">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Form Tambah Buku</h5>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label>ID Buku</label>
                    <input type="text" name="id_buku" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Judul Buku</label>
                    <input type="text" name="judul_buku" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Pengarang</label>
                    <input type="text" name="pengarang" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Tahun Terbit</label>
                    <input type="number" name="th_terbit" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Upload File Buku (PDF)</label>
                    <input type="file" name="file_buku" class="form-control" accept="application/pdf">
                </div>
                <button type="submit" name="simpan" class="btn btn-success">
                    <i class="fa fa-check"></i> Simpan
                </button>
                <a href="index.php?page=MyApp/data_buku" class="btn btn-secondary">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </form>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
