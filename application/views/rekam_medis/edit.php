<div class="container-fluid mt-4">

<div class="header-box">
    <h2>✏ Edit Rekam Medis</h2>
    <p>Perbarui data pemeriksaan pasien</p>
</div>

<div class="card-form">

<form method="post" action="<?= site_url('rekam_medis/update'); ?>">

<input type="hidden" name="id_rekam" value="<?= $rekam->id_rekam; ?>">

<!-- PASIEN -->
<div class="form-group">
    <label>Pasien</label>
    <select name="id_pasien" class="form-control">
        <?php foreach($pasien as $p): ?>
            <option value="<?= $p->id_pasien; ?>"
                <?= ($p->id_pasien == $rekam->id_pasien) ? 'selected' : ''; ?>>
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
                <?= ($d->id_dokter == $rekam->id_dokter) ? 'selected' : ''; ?>>
                <?= $d->nama_dokter; ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<!-- KELUHAN -->
<div class="form-group">
    <label>Keluhan</label>
    <textarea name="keluhan" class="form-control"><?= $rekam->keluhan; ?></textarea>
</div>

<!-- DIAGNOSA -->
<div class="form-group">
    <label>Diagnosa</label>
    <input type="text" name="diagnosa" class="form-control" value="<?= $rekam->diagnosa; ?>">
</div>

<!-- TINDAKAN -->
<div class="form-group">
    <label>Tindakan</label>
    <input type="text" name="tindakan" class="form-control" value="<?= $rekam->tindakan; ?>">
</div>

<!-- TANGGAL -->
<div class="form-group">
    <label>Tanggal</label>
    <input type="date" name="tanggal" class="form-control" value="<?= $rekam->tanggal; ?>">
</div>

<button type="submit" class="btn-save">💾 Update Data</button>

<a href="<?= site_url('rekam_medis'); ?>" class="btn-back">Kembali</a>

</form>

</div>
</div>

<style>

body{background:#eef2f7;font-family:Segoe UI;}

.header-box{
    background:#0984e3;
    color:white;
    padding:18px;
    border-radius:14px;
    margin-bottom:15px;
}

.card-form{
    background:white;
    padding:20px;
    border-radius:14px;
}

.form-control{
    width:100%;
    padding:10px;
    border-radius:10px;
    border:1px solid #ccc;
    margin-bottom:10px;
}

.btn-save{
    background:#00b894;
    color:white;
    padding:10px 15px;
    border:none;
    border-radius:10px;
}

.btn-back{
    margin-left:10px;
    background:#636e72;
    color:white;
    padding:10px 15px;
    border-radius:10px;
    text-decoration:none;
}

</style>