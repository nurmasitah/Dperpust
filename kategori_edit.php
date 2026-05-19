<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Kategori</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="" method="POST">
                <?php
                    $id = $_GET['id'];

                    // Ambil data lama
                    $query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
                    $data = mysqli_fetch_array($query);

                    if(isset($_POST['submit'])) {
                        $kategori = strtolower($_POST['kategori']);

                        // Cek duplikat (kecuali data yang sedang diedit)
                        $cek = mysqli_query($koneksi, "SELECT * FROM kategori WHERE LOWER(nama_kategori)=LOWER('$kategori') AND id_kategori != '$id'");
                        $check = mysqli_num_rows($cek);

                        if ($check > 0) {
                            echo '<script>alert("Data sudah ada di database!");</script>';
                        } else {
                            $update = mysqli_query($koneksi, "UPDATE kategori SET nama_kategori='$kategori' WHERE id_kategori='$id'");

                            if ($update) {
                                echo '<script>alert("Edit data berhasil"); window.location="?page=kategori";</script>';
                            } else {
                                echo '<script>alert("Edit data gagal");</script>';
                            }
                        }
                    }
                ?>

                <!-- Form Group -->
                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Nama Kategori</label>
                    <div class="col-md-6">
                        <input 
                            type="text" 
                            class="form-control" 
                            name="kategori" 
                            value="<?php echo $data['nama_kategori']; ?>" 
                            required>
                    </div>
                </div>

                <!-- Button Area -->
                <div class="row">
                    <div class="col-md-9 offset-md-3">
                        <button type="submit" class="btn btn-primary" name="submit">
                            Simpan
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            Reset
                        </button>
                        <a href="?page=kategori" class="btn btn-danger">
                            Kembali
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>