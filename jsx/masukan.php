<?php 
include 'header.php'; 
include '../config/koneksi.php'; 
$conn = $koneksi;
?>

<style>
/* Supaya tidak tabrakan dengan sidebar */
.main-content {
    margin-left: 260px; /* sesuaikan dengan lebar sidebar */
    padding: 30px;
}

/* Responsive jika sidebar collapse */
@media (max-width: 992px) {
    .main-content {
        margin-left: 0;
        padding: 20px;
    }
}

.table td {
    vertical-align: middle;
}
</style>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="fa fa-comments text-primary"></i> Aspirasi Jamaah
        </h4>
        <span class="badge bg-primary">
            Data Masuk
        </span>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Jamaah</th>
                        <th>Kontak</th>
                        <th width="140">Jenis Aspirasi</th>
                        <th>Pesan</th>
                        <th width="160">Tanggal</th>
                        <th width="80">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT * FROM jendela_aspirasi ORDER BY created_at DESC";
                $result = $conn->query($sql);
                $no = 1;

                if ($result->num_rows > 0):
                    while($row = mysqli_fetch_assoc($result)):
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_jamaah']) ?></td>
                        <td><?= htmlspecialchars($row['kontak']) ?></td>
                        <td class="text-center">
                            <span class="badge bg-info text-dark">
                                <?= ucfirst($row['jenis_aspirasi']) ?>
                            </span>
                        </td>
                        <td style="max-width:350px">
                            <?= nl2br(htmlspecialchars($row['pesan'])) ?>
                        </td>
                        <td class="text-center">
                            <?= date('d-m-Y H:i', strtotime($row['created_at'])) ?>
                        </td>
                        <td class="text-center">
                            <a href="hapus_aspirasi.php?id=<?= $row['id'] ?>"
                               class="btn btn-outline-danger btn-sm"
                               onclick="return confirm('Hapus aspirasi ini?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php
                    endwhile;
                else:
                ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada aspirasi masuk
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
