<div class="container-fluid mt-4 edit-page">

<!-- HEADER -->
<div class="header-box">
    <div>
        <h2>✏ Edit Pendaftaran</h2>
        <p>Perbarui data pendaftaran pasien</p>
    </div>
</div>

<!-- CARD FORM -->
<div class="card-form">

<form method="post" action="<?= site_url('pendaftaran/update'); ?>">

    <input type="hidden" name="id_pendaftaran" value="<?= $pendaftaran->id_pendaftaran; ?>">

    <!-- PASIEN -->
    <div class="form-group">
        <label>Pasien</label>
        <select name="id_pasien" class="form-control">
            <?php foreach($pasien as $p): ?>
                <option value="<?= $p->id_pasien; ?>"
                    <?= ($p->id_pasien == $pendaftaran->id_pasien) ? 'selected' : ''; ?>>
                    <?= $p->nama_pasien; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- DOKTER -->
    <div class="form-group">
        <label>Dokter</label>
        <select name="id_dokter" class="form-control">
            <?php foreach($dokter as $d): ?>
                <option value="<?= $d->id_dokter; ?>"
                    <?= ($d->id_dokter == $pendaftaran->id_dokter) ? 'selected' : ''; ?>>
                    <?= $d->nama_dokter; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- KELUHAN -->
    <div class="form-group">
        <label>Keluhan Penyakit</label>
        <textarea name="keluhan_penyakit" class="form-control" rows="3"><?= $pendaftaran->keluhan_penyakit; ?></textarea>
    </div>

    <!-- TANGGAL -->
    <div class="form-group">
        <label>Tanggal Kunjungan</label>
        <input type="date" name="tanggal_kunjungan"
               value="<?= $pendaftaran->tanggal_kunjungan; ?>"
               class="form-control">
    </div>

    <!-- STATUS -->
    <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="dalam proses" <?= ($pendaftaran->status=="dalam proses")?'selected':''; ?>>Dalam Proses</option>
            <option value="disetujui" <?= ($pendaftaran->status=="disetujui")?'selected':''; ?>>Disetujui</option>
            <option value="ditolak" <?= ($pendaftaran->status=="ditolak")?'selected':''; ?>>Ditolak</option>
        </select>
    </div>

    <!-- BUTTON -->
    <button type="submit" class="btn-update">
        💾 Update Data
    </button>

    <a href="<?= site_url('pendaftaran'); ?>" class="btn-back">
        Kembali
    </a>

</form>

</div>
</div>

<!-- ================= CSS ================= -->
<style>

body{
    background:#f1f2f6;
    font-family:Arial;
}

/* HEADER */
.header-box{
    background:#6c5ce7;
    color:white;
    padding:18px;
    border-radius:12px;
    margin-bottom:15px;
}

/* CARD */
.card-form{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

/* FORM */
.form-group{
    margin-bottom:12px;
}

label{
    font-weight:bold;
    font-size:13px;
}

/* INPUT */
.form-control{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
}

.form-control:focus{
    border-color:#6c5ce7;
    outline:none;
}

/* BUTTON UPDATE */
.btn-update{
    background:#00b894;
    color:white;
    padding:10px 15px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

.btn-update:hover{
    background:#019875;
}

/* BACK BUTTON */
.btn-back{
    background:#636e72;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
    margin-left:8px;
    display:inline-block;
}

.btn-back:hover{
    background:#2d3436;
}

</style>