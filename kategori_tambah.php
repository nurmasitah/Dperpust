<div class="container-fluid">
    <h2 class="mb-4 text-gray-800">Kategori Buku</h2>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="" method="POST">
                <?php
                // ... bagian atas kode tetap sama ...
                if (isset($_POST['submit'])) {
                $kategori = strtolower($_POST['kategori']);
    
                // 1. Ganti 'kategori' di WHERE menjadi 'nama_kategori'
                $cek = mysqli_query($koneksi, "SELECT * FROM kategori WHERE LOWER(nama_kategori)='$kategori'");
                $check = mysqli_num_rows($cek);
    
                if ($check > 0) {
                echo "Data Yang dimasukkan sudah ada";
                } else {
                 // 2. Ganti 'kategori' di INSERT INTO menjadi 'nama_kategori'
                $query = mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$kategori')");
        
                if ($query) {
                echo "<script>alert('Kategori berhasil ditambahkan'); </script>";
                } else {
                // Tips: Tambahkan mysqli_error untuk melihat pesan error database jika gagal
                echo "Error: " . mysqli_error($koneksi);
        }
    }
}
// ... bagian bawah kode tetap sama ...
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