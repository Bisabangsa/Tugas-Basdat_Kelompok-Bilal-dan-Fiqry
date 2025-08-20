<?php
include "auth.php";
include "koneksi.php";
include "proses_mahasiswa.php";
?>

 <!-- Tombol Logout -->
    <div class="text-end mt-2 mb-2">
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .mx-auto { width: 100%; max-width: 1200px; }
        .card { margin-top: 10px; }
    </style>
</head>
<body>
<div class="mx-auto">

    <!-- Header -->
    <div class="card-header text-white text-center" style="background-color: #00FA9A; margin-top: 15px; padding: 15px 0; font-size: 2rem; font-weight: bold; display: flex; justify-content: center; align-items: center;">
    SMK 1 SIMPANG KATIS
</div>

    <!-- Pesan -->
    <div class="card-body">
    <?php 
    if($error){
        ?>
        <div class="alert alert-danger" role="alert">
             <?php echo $error ?>
        </div>
        <?php
        header("refresh:5;url=index.php");//5: detik
    }
    ?>
    <?php 
    if($sukses){
        ?>
        <div class="alert alert-success" role="alert">
             <?php echo $sukses ?>
        </div>
        <?php
        header("refresh:5;url=index.php");//5: detik
    }
    ?>

    <!-- Form -->
    <?php include "form_mahasiswa.php"; ?>

    <!-- Tabel -->
    <?php include "tabel_mahasiswa.php"; ?>

</div>
</body>
</html>
