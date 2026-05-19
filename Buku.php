<div class="container-fluid">
    <h1 class="mt-4">Daftar Buku</h1>
    <a href="?page=tambah_buku" class="btn btn-primary mb-3">Tambah Buku</a>

    <div class="row mb-3">
        <div class="col-md-3">
            <input type="text" class="form-control" placeholder="Nama Buku">
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control" placeholder="Tahun Terbit">
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control" placeholder="Penulis">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">Cari</button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Judul</th>
                        <th>Nama Kategori</th>
                        <th>Gambar</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th>ISBN</th>
                        <th>Jumlah</th>
                        <th>Sinopsis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                   <?php 
        $no = 1;
        $query = mysqli_query($koneksi, "
        SELECT buku.*, kategori.nama_kategori 
        FROM buku LEFT JOIN kategori 
        ON buku.id_kategori = kategori.id_kategori");
        while ($data = mysqli_fetch_array($query)) :
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $data['judul']; ?></td>
            <td><?= $data['id_kategori']; ?></td>
            <td>
                 <img src="Foto/<?= $data['gambar']; ?>" width="100px">
            </td>
            <td><?= $data['penulis']; ?></td>
            <td><?= $data['penerbit']; ?></td>
            <td><?= $data['tahun_terbit']; ?></td>
            <td><?= $data['isbn']; ?></td>
            <td><?= $data['jumlah']; ?></td>
            <td><?= $data['sinopsis']; ?></td>
            <td>
                <a href="?page=buku_detail&id=<?= $data['id_buku']; ?>" class="btn btn-sm btn-success">Detail</a>
                <a href="?page=buku_ubah&id=<?= $data['id_buku']; ?>" class="btn btn-sm btn-info">Ubah</a>
                <a href="?page=buku_hapus&id=<?=  $data['id_buku']; ?>" class="btn btn-sm btn-danger">Hapus</a>
           </td>
        </tr>
          <?php endwhile; ?>
    </tbody>
  </table>
 </div>
</div>
</div>


