<?php 
include 'header.php'; 
include '../config/koneksi.php'; 
$conn = $koneksi;
?>
<style>
    /* ===== LAYOUT ADMIN DENGAN SIDEBAR ===== */
.content-wrapper {
    margin-left: 260px; /* sesuaikan dengan lebar sidebar */
    padding: 20px;
    min-height: 100vh;
    transition: all 0.3s ease;
}

/* Jika sidebar collapse */
.sidebar-collapsed .content-wrapper {
    margin-left: 80px;
}

/* Mobile */
@media (max-width: 992px) {
    .content-wrapper {
        margin-left: 0;
    }
}

</style>

<div class="content-wrapper">
    <div class="container-fluid mt-4">

    <h2 class="text-center mb-4">💰 Data Donasi Masjid</h2>

    <!-- Form Tambah Donasi -->
    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">✨ Tambah Data</h4>
                </div>
                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nama_donatur" class="form-label">📝 Nama Donatur</label>
                            <input type="text" class="form-control" name="nama_donatur" required>
                        </div>
                        <div class="mb-3">
                            <label for="jenis_donasi" class="form-label">📦 Jenis Donasi</label>
                            <select class="form-select" name="jenis_donasi" required>
                                <option value="Zakat">Zakat</option>
                                <option value="Wakaf">Zakat terikat</option>
                                <option value="Infaq">Infaq</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">💰 Jumlah (Rp)</label>
                            <input type="number" class="form-control" name="jumlah" required>
                        </div>
                        <div class="mb-3">
                            <label for="bukti_kwitansi" class="form-label">📸 Upload Bukti Kwitansi</label>
                            <input type="file" class="form-control" name="bukti_kwitansi">
                        </div>
                        <button type="submit" name="submit" class="btn btn-success w-100 fw-bold">
                            <i class="fas fa-donate"></i> Simpan Data
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Data Donasi -->
    <div class="row mt-5">
        <div class="col-lg-10 mx-auto "></div></div>
            <div class="card shadow-lg border-2">
                <div class="card-header bg-primary text-white text-left">
                    <h4 class="mb-0">📊 Data Donasi</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Donatur</th>
                                    <th>Jenis Donasi</th>
                                    <th>Jumlah (Rp)</th>
                                    <th>Bukti Kwitansi</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM donasi ORDER BY created_at DESC";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        echo "<tr>
                                                <td>".htmlspecialchars($row["id"])."</td>
                                                <td>".htmlspecialchars($row["nama_donatur"])."</td>
                                                <td>".htmlspecialchars($row["jenis_donasi"])."</td>
                                                <td>".number_format($row["jumlah"], 0, ',', '.')."</td>
                                                <td>";
                                        if (!empty($row["bukti_kwitansi"])) {
                                            echo "<a href='uploads/".$row["bukti_kwitansi"]."' target='_blank'>
                                                    <img src='uploads/".$row["bukti_kwitansi"]."' alt='Bukti' width='50' class='rounded shadow-sm'>
                                                  </a>";
                                        } else {
                                            echo "<span class='text-danger'>Tidak ada</span>";
                                        }
                                        echo "</td>
                                              <td>".$row["created_at"]."</td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='text-danger'>Tidak ada data</td></tr>";
                                }
                                $conn->close();
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

<?php include 'footer.php'; ?>
