<div class="container-fluid mt-4">

    <!-- HEADER -->
    <div class="form-header shadow-sm">
        <div>
            <h2><i class="fas fa-procedures"></i> Form Pendaftaran Pasien</h2>
            <p>Silakan isi data pasien dengan lengkap</p>
        </div>
    </div>

    <!-- CARD FORM -->
    <div class="card-form shadow">

        <form method="post" action="<?= site_url('pasien/simpan'); ?>">

            <div class="form-body">

                <div class="form-group">
                    <label>Nama Pasien</label>
                    <input type="text" name="nama_pasien" class="form-control" placeholder="Masukkan nama pasien" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                </div>

                <div class="form-group">
                    <label>No Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" placeholder="08xxxxxxxxxx" required>
                </div>

                <div class="form-group">
                    <label>Pilih Dokter</label>
                    <select name="id_dokter" class="form-control" required>
                        <option value="">-- Pilih Dokter --</option>

                        <?php foreach($list_dokter as $d): ?>
                            <option value="<?= $d->id_dokter; ?>">
                                <?= $d->nama_dokter; ?> - <?= $d->spesialis; ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Simpan Data
                </button>

                <a href="<?= site_url('pasien'); ?>" class="btn-back">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

<!-- STYLE MODERN -->
<style>

body {
    background: #eef3ff;
}

/* HEADER */
.form-header {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    padding: 20px;
    border-radius: 16px;
    margin-bottom: 20px;
}

.form-header h2 {
    margin: 0;
    font-weight: bold;
}

.form-header p {
    margin: 0;
    font-size: 13px;
    opacity: 0.9;
}

/* CARD FORM */
.card-form {
    background: white;
    padding: 25px;
    border-radius: 16px;
}

/* LABEL */
label {
    font-weight: 600;
    margin-bottom: 5px;
}

/* INPUT */
.form-control {
    border-radius: 10px;
    padding: 10px;
    border: 1px solid #dcdde1;
}

.form-control:focus {
    border-color: #4facfe;
    box-shadow: 0 0 8px rgba(79,172,254,0.3);
}

/* BUTTON SIMPAN */
.btn-submit {
    background: linear-gradient(135deg, #00b09b, #96c93d);
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 10px;
    margin-top: 15px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.btn-submit:hover {
    transform: scale(1.05);
}

/* BUTTON BACK */
.btn-back {
    display: inline-block;
    margin-left: 10px;
    padding: 10px 18px;
    background: #57606f;
    color: white;
    border-radius: 10px;
    text-decoration: none;
}

.btn-back:hover {
    background: #2f3542;
}

</style>