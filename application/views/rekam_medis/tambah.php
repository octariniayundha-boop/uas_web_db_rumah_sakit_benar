<div class="container-fluid mt-4">

<!-- HEADER -->
<div class="header-box">
    <h2>➕ Tambah Rekam Medis</h2>
    <p>Isi data pemeriksaan pasien dengan lengkap</p>
</div>

<!-- FORM CARD -->
<div class="card-form">

<form method="post" action="<?= site_url('rekam_medis/simpan'); ?>">

    <!-- PASIEN -->
    <div class="form-group">
        <label>Pasien</label>
        <select name="id_pasien" class="form-control" required>
            <option value="">-- Pilih Pasien --</option>
            <?php foreach($pasien as $p): ?>
                <option value="<?= $p->id_pasien; ?>">
                    <?= $p->nama_pasien; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- DOKTER -->
    <div class="form-group">
        <label>Dokter</label>
        <select name="id_dokter" class="form-control" required>
            <option value="">-- Pilih Dokter --</option>
            <?php foreach($dokter as $d): ?>
                <option value="<?= $d->id_dokter; ?>">
                    <?= $d->nama_dokter; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- KELUHAN -->
    <div class="form-group">
        <label>Keluhan</label>
        <textarea name="keluhan" class="form-control" rows="3" required></textarea>
    </div>

    <!-- DIAGNOSA -->
    <div class="form-group">
        <label>Diagnosa</label>
        <input type="text" name="diagnosa" class="form-control" required>
    </div>

    <!-- TINDAKAN -->
    <div class="form-group">
        <label>Tindakan Medis</label>
        <input type="text" name="tindakan" class="form-control" required>
    </div>

    <!-- TANGGAL -->
    <div class="form-group">
        <label>Tanggal Periksa</label>
        <input type="date" name="tanggal" class="form-control" required>
    </div>

    <!-- BUTTON -->
    <button type="submit" class="btn-save">
        💾 Simpan Data
    </button>

</form>

</div>
</div>

<!-- ================= STYLE ================= -->
<style>

body{
    background:#eef2f7;
    font-family: 'Segoe UI', sans-serif;
}

/* HEADER */
.header-box{
    background:#0984e3;
    color:white;
    padding:18px;
    border-radius:14px;
    margin-bottom:15px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

/* CARD FORM */
.card-form{
    background:white;
    padding:20px;
    border-radius:14px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

/* FORM */
.form-group{
    margin-bottom:15px;
}

label{
    font-weight:600;
    color:#2d3436;
    margin-bottom:5px;
    display:block;
}

.form-control{
    width:100%;
    padding:10px;
    border-radius:10px;
    border:1px solid #dfe6e9;
    outline:none;
    transition:0.2s;
}

.form-control:focus{
    border-color:#0984e3;
    box-shadow:0 0 5px rgba(9,132,227,0.3);
}

/* BUTTON */
.btn-save{
    background:#00b894;
    color:white;
    padding:10px 18px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    margin-top:10px;
    transition:0.2s;
}

.btn-save:hover{
    background:#019875;
    transform:scale(1.03);
}

</style>