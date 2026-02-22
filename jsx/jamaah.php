<?php include 'header.php';?>
<main class="content">
            <h2>Data Jama'ah Masjid</h2>
            <p>Kelola data jama'ah Masjid At-Taqwa di sini.</p>

            <!-- Form Tambah Jama'ah -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-user-plus"></i> Tambah Jama'ah
                </div>
                <div class="card-body">
                    <form id="formJamaah">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="noHp" class="form-label">No HP</label>
                            <input type="text" class="form-control" id="noHp" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" rows="2" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                    </form>
                </div>
            </div>

            <!-- Tabel Daftar Jama'ah -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-list"></i> Daftar Jama'ah
                </div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>No HP</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="dataJamaah">
                            <!-- Data akan ditampilkan di sini -->
                        </tbody>
                    </table>
                </div>
            </div>
    </main>
    <!-- Script JavaScript untuk Tambah Data Jama'ah -->
    <script>
        document.getElementById('formJamaah').addEventListener('submit', function(event) {
            event.preventDefault();

            // Ambil nilai input
            let nama = document.getElementById('nama').value;
            let noHp = document.getElementById('noHp').value;
            let alamat = document.getElementById('alamat').value;

            // Tambahkan data ke tabel
            let tableBody = document.getElementById('dataJamaah');
            let newRow = document.createElement('tr');
            let rowCount = tableBody.rows.length + 1;

            newRow.innerHTML = `
                <td>${rowCount}</td>
                <td>${nama}</td>
                <td>${noHp}</td>
                <td>${alamat}</td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="hapusJamaah(this)">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </td>
            `;

            tableBody.appendChild(newRow);

            // Reset form setelah tambah data
            document.getElementById('formJamaah').reset();
        });

        function hapusJamaah(button) {
            let row = button.parentElement.parentElement;
            row.remove();
        }
    </script>

<?php include 'footer.php';?>