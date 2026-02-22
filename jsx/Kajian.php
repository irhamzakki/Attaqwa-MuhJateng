<?php
include 'header.php';
include '../config/koneksi.php';

// SIMPAN DATA
if (isset($_POST['simpan'])) {
    $stmt = $koneksi->prepare("
        INSERT INTO kajian_masjid 
        (nama_penceramah, judul_kajian, jenis_kajian, isi_ceramah, tanggal, waktu, lokasi, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssssss",
        $_POST['nama_penceramah'],
        $_POST['judul_kajian'],
        $_POST['jenis_kajian'],
        $_POST['isi_ceramah'],
        $_POST['tanggal'],
        $_POST['waktu'],
        $_POST['lokasi'],
        $_POST['status']
    );

    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Kajian berhasil disimpan'); location='kajian.php';</script>";
}
?>

<main class="content">

    <!-- JUDUL -->
    <div class="mb-4">
        <h4 class="fw-bold">
            <i class="fa fa-book-open text-primary me-2"></i>
            Manajemen Kajian & Khutbah
        </h4>
        <p class="text-muted mb-0">Kelola data kajian dan khutbah masjid</p>
    </div>

    <!-- FORM INPUT (ATAS) -->
    <div class="card shadow border-0 rounded-4 mb-4">
        <div class="card-header bg-primary text-white">
            <strong>➕ Tambah Data Kajian</strong>
        </div>

        <div class="card-body">
            <form method="POST">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Penceramah</label>
                        <input type="text" name="nama_penceramah" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Judul Kajian</label>
                        <input type="text" name="judul_kajian" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Jenis Kajian</label>
                        <select name="jenis_kajian" class="form-select" required>
                            <option>Kajian Rutin</option>
                            <option>Khutbah Jumat</option>
                            <option>Kajian Akbar</option>
                            <option>Pengajian Umum</option>
                            <option>Kajian Ramadhan</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Waktu</label>
                        <input type="time" name="waktu" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" value="Masjid Attaqwa">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="publish">Publish</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Isi Ceramah</label>
                        <textarea name="isi_ceramah" rows="4" class="form-control" required></textarea>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" name="simpan" class="btn btn-primary px-4">
                            <i class="fa fa-save me-1"></i> Simpan Kajian
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA (BAWAH) -->
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-dark text-white">
            <strong>📚 Daftar Kajian & Khutbah</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Judul</th>
                        <th>Penceramah</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "
                    SELECT * FROM kajian_masjid
                    ORDER BY tanggal DESC
                ");

                while ($row = mysqli_fetch_assoc($data)):
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['judul_kajian']) ?></td>
                        <td><?= htmlspecialchars($row['nama_penceramah']) ?></td>
                        <td class="text-center">
                            <span class="badge bg-info text-dark">
                                <?= $row['jenis_kajian'] ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?= date('d-m-Y', strtotime($row['tanggal'])) ?>
                        </td>
                        <td class="text-center">
                            <span class="badge <?= $row['status']=='publish'?'bg-success':'bg-secondary' ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                    </tr>
                <?php endwhile; ?>

                </tbody>
            </table>
        </div>
    </div>

</main>


<?php include 'footer.php'; ?>
