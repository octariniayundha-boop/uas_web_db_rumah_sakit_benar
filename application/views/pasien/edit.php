<div class="edit-page">

<div class="container-fluid mt-4">

    <!-- HEADER -->
    <div class="edit-header shadow-sm">
        <div>
            <h2><i class="fas fa-user-edit"></i> Edit Pasien</h2>
            <p>Perbarui data pasien rumah sakit dengan benar</p>
        </div>
    </div>

    <!-- CARD -->
    <div class="card-edit shadow">

        <form method="post" action="<?= site_url('pasien/update'); ?>">

            <input type="hidden" name="id_pasien" value="<?= $pasien->id_pasien; ?>">

            <div class="form-body">

                <div class="form-group">
                    <label>Nama Pasien</label>
                    <input type="text" name="nama_pasien"
                           value="<?= $pasien->nama_pasien; ?>"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir"
                           value="<?= $pasien->tanggal_lahir; ?>"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required><?= $pasien->alamat; ?></textarea>
                </div>

                <div class="form-group">
                    <label>No Telepon</label>
                    <input type="text" name="no_telepon"
                           value="<?= $pasien->no_telepon; ?>"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn-update">
                    <i class="fas fa-save"></i> Update Data
                </button>

                <a href="<?= site_url('pasien'); ?>" class="btn-back">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</div>

<!-- STYLE MODERN (SOLID COLOR, NO GRADIENT) -->
<style>

.edit-page {
    min-height: 100vh;
    background: #cfd8dc; /* abu modern biar gak putih */
    padding: 20px;
}

/* HEADER */
.edit-header {
    background: #1976d2;
    color: white;
    padding: 20px;
    border-radius: 14px;
    margin-bottom: 20px;
}

.edit-header h2 {
    margin: 0;
    font-weight: bold;
}

.edit-header p {
    margin: 0;
    opacity: 0.9;
}

/* CARD */
.card-edit {
    background: #ffffff;
    padding: 25px;
    border-radius: 14px;
}

/* LABEL */
label {
    font-weight: 600;
    margin-bottom: 5px;
}

/* INPUT */
.form-control {
    border-radius: 10px;
    border: 1px solid #b0bec5;
    padding: 10px;
}

.form-control:focus {
    border-color: #1976d2;
    box-shadow: 0 0 5px rgba(25,118,210,0.3);
}

/* BUTTON UPDATE */
.btn-update {
    background: #2e7d32;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.2s;
}

.btn-update:hover {
    background: #1b5e20;
    transform: translateY(-2px);
}

/* BUTTON BACK */
.btn-back {
    display: inline-block;
    margin-left: 10px;
    padding: 10px 18px;
    background: #455a64;
    color: white;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.2s;
}

.btn-back:hover {
    background: #263238;
    transform: translateY(-2px);
}

</style>