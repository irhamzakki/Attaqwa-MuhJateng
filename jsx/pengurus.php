<?php include 'header.php';?>
<main class="content">
    <h2>Selamat Datang di Dashboard</h2>
    <p>Silakan tambahkan data baru atau lihat daftar data yang sudah tersedia.</p>

    <!-- Tombol Tambah Data -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Pengurus</h4>
        <button class="btn btn-primary" onclick="tambahData()">
            <i class="fas fa-plus"></i> Tambah Data
        </button>
    </div>

    <!-- Tabel Data -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>id</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Email</th>
                    <th>No Hp</th>
                    <th>Taggal Bergabung</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                
                        
            </tbody>
        </table>
    </div>
</main>

<script>
    function tambahData() {
        alert("Fungsi tambah data belum tersedia.");
    }
</script>


<?php include 'footer.php';?>