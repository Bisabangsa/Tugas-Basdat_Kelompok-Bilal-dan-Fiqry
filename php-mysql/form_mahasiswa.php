<div class="card">
    <div class="card-body">
        <form action="" method="POST">
            <!-- NISN -->
            <div class="mb-3 row">
                <label for="nisn" class="col-sm-2 col-form-label">NISN</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="nisn" name="nisn" value="<?= $nisn ?>">
                </div>
            </div>
            <!-- Nama -->
            <div class="mb-3 row">
                <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= $nama ?>">
                </div>
            </div>
            <!-- Alamat -->
            <div class="mb-3 row">
                <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="alamat" name="alamat" value="<?= $alamat ?>">
                </div>
            </div>
            <!-- Fakultas -->
            <div class="mb-3 row">
                <label for="fakultas" class="col-sm-2 col-form-label">Fakultas</label>
                <div class="col-sm-10">
                    <select class="form-control" name="fakultas" id="fakultas">
                        <option value="">- pilih universitas -</option>
                        <option value="universitas indonesia" <?= $fakultas == "universitas indonesia" ? "selected" : "" ?>>Universitas Indonesia</option>
                        <option value="universitas gadjah mada" <?= $fakultas == "universitas gadjah mada" ? "selected" : "" ?>>Universitas Gadjah Mada</option>
                    </select>
                </div>
            </div>
            <!-- Tombol Simpan -->
            <div class="mb-3 row">
                <div class="offset-sm-2 col-sm-10">
                    <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary"/>
                </div>
            </div>
        </form>
    </div>
</div>
