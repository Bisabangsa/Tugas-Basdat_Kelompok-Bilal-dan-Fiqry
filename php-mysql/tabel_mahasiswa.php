<!-- Header -->
    <div class="card-header text-white text-center" style="background-color: #00FA9A; margin-top: 15px; padding: 15px 0; font-size: 2rem; font-weight: bold; display: flex; justify-content: center; align-items: center;">
    DATA MAHASISWA
</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th><th>NISN</th><th>Nama</th><th>Alamat</th><th>Fakultas</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql2 = "SELECT * FROM mahasiswa ORDER BY id DESC";
                $q2 = mysqli_query($koneksi, $sql2);
                $urut = 1;
                while ($r2 = mysqli_fetch_array($q2)) {
                    ?>
                    <tr>
                        <td><?= $urut++ ?></td>
                        <td><?= $r2['nisn'] ?></td>
                        <td><?= $r2['nama'] ?></td>
                        <td><?= $r2['alamat'] ?></td>
                        <td><?= $r2['fakultas'] ?></td>
                        <td>
                            <a href="index.php?op=edit&id=<?= $r2['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="index.php?op=delete&id=<?= $r2['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin Mau Menghapus Data Ini?')">Delete</a>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
