<?php
$nisn = $nama = $alamat = $fakultas = "";
$sukses = $error = "";

// ✅ Penting: pastikan $op selalu ada

$op = isset($_GET['op']) ? $_GET['op'] : "";

// --- Hapus data ---
if ($op == 'delete') {
    $id = $_GET['id'];
    $sql1 = "DELETE FROM mahasiswa WHERE id='$id'";
    $q1 = mysqli_query($koneksi, $sql1);
    if ($q1) {
        $sukses = "Berhasil hapus data";
    } else {
        $error = "Gagal hapus data";
    }
}

// --- Edit data ---
if ($op == 'edit') {
    $id = $_GET['id'];
    $sql1 = "SELECT * FROM mahasiswa WHERE id='$id'";
    $q1 = mysqli_query($koneksi, $sql1);
    $r1 = mysqli_fetch_array($q1);
    $nisn = $r1['nisn'];
    $nama = $r1['nama'];
    $alamat = $r1['alamat'];
    $fakultas = $r1['fakultas'];

    if ($nisn == '') {
        $error = "Data tidak ditemukan";
    }
}

// --- Simpan data (INSERT atau UPDATE) ---
if (isset($_POST['simpan'])) {
    $nisn = $_POST['nisn'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $fakultas = $_POST['fakultas'];

    if ($nisn && $nama && $alamat && $fakultas) {
        // Cek apakah NISN sudah dipakai oleh orang lain
        $cek = mysqli_query($koneksi, 
            "SELECT * FROM mahasiswa WHERE nisn='$nisn'" . 
            ($op == 'edit' ? " AND id!='$id'" : "")
        );

        if (mysqli_num_rows($cek) > 0) {
            $error = "NISN '$nisn' sudah terdaftar. Gunakan NISN lain.";
        } else {
            if ($op == 'edit') {
                $sql1 = "UPDATE mahasiswa SET nisn='$nisn', nama='$nama', alamat='$alamat', fakultas='$fakultas' WHERE id='$id'";
                $q1 = mysqli_query($koneksi, $sql1);
                if ($q1) {
                    $sukses = "Data berhasil diupdate";
                } else {
                    $error = "Gagal update data";
                }
            } else {
                $sql1 = "INSERT INTO mahasiswa (nisn, nama, alamat, fakultas) VALUES ('$nisn','$nama','$alamat','$fakultas')";
                $q1 = mysqli_query($koneksi, $sql1);
                if ($q1) {
                    $sukses = "Data berhasil ditambahkan";
                } else {
                    $error = "Gagal tambah data: " . mysqli_error($koneksi);
                }
            }
        }
    } else {
        $error = "Silakan isi semua data!";
    }
}
?>
