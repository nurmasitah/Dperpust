<div class="container-fluid">
    <h2 class="mb-4 text-gray-800">Kategori Buku</h2>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="" method="POST">
                <?php
                // Pastikan file koneksi sudah di-include di atas atau di sini
                // include 'koneksi.php'; 

                if (isset($_POST['submit'])) {
                    // Ambil data dan bersihkan untuk keamanan
                    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
                    $kategori_v = strtolower($kategori);

                    // 1. Cek apakah kategori sudah ada (Gunakan nama kolom yang sesuai di DB)
                    $cek = mysqli_query($koneksi, "SELECT * FROM kategori WHERE LOWER(nama_kategori)='$kategori_v'");
                    
                    if (mysqli_num_rows($cek) > 0) {
                        echo "<div class='alert alert-danger'>Data yang dimasukkan sudah ada!</div>";
                    } else {
                        // 2. Insert data ke database
                        $query = mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$kategori')");
                
                        if ($query) {
                            echo "<script>
                                    alert('Kategori berhasil ditambahkan');
                                    window.location.href='?page=kategori';
                                  </script>";
                        } else {
                            // Menampilkan error spesifik dari database jika query gagal
                            echo "<div class='alert alert-danger'>Error: " . mysqli_error($koneksi) . "</div>";
                        }
                    }
                } // Penutup if isset submit
                ?>

                <div class="form-group mb-3">
                    <label for="kategori" class="font-weight-bold text-gray-800">Nama Kategori</label>
                    <input type="text" name="kategori" id="kategori" class="form-control" placeholder="Masukkan nama kategori" required>
                </div>
                <div class="form-group mb-0">
                    <button type="submit" class="btn btn-primary" name="submit" value="submit">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <a href="?page=kategori" class="btn btn-danger">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>