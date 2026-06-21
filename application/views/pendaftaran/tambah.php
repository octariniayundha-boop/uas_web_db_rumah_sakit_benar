<div class="container-fluid mt-4">

<!-- CSS WAJIB DI ATAS -->
<style>
body{
    background:#f1f2f6;
    font-family:Arial;
}

/* HEADER */
.header-box{
    background:linear-gradient(135deg,#0984e3,#6c5ce7);
    color:white;
    padding:18px;
    border-radius:12px;
    margin-bottom:15px;
}

/* CARD */
.card-table{
    background:white;
    padding:15px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

/* BUTTON */
.btn-add{
    background:linear-gradient(135deg,#00b894,#00cec9);
    color:white;
    padding:10px 15px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    text-decoration:none;
    font-weight:bold;
}

.btn-add:hover{
    opacity:0.85;
}
</style>

<!-- HEADER -->
<div class="header-box">
    <div>
        <h2>➕ Tambah Pendaftaran</h2>
        <p>Form pendaftaran pasien rumah sakit</p>
    </div>
</div>

<!-- ALERT -->
<?php if($this->session->flashdata('error')) { ?>
<div style="background:#e74c3c;color:white;padding:10px;border-radius:8px;margin-bottom:10px;">
    <?= $this->session->flashdata('error'); ?>
</div>
<?php } ?>

<!-- FORM -->
<div class="card-table" style="max-width:650px; margin:auto;">

<form action="<?= site_url('pendaftaran/simpan'); ?>" method="post">

<table style="width:100%; border-collapse:collapse;">

<tr>
    <td style="padding:10px;font-weight:bold;">👤 Pasien</td>
    <td>
        <select name="id_pasien" required
            style="width:100%;padding:10px;border-radius:8px;border:1px solid #ccc;">
            <option value="">-- Pilih Pasien --</option>
            <?php foreach($pasien as $p){ ?>
                <option value="<?= $p->id_pasien; ?>">
                    <?= $p->nama_pasien; ?>
                </option>
            <?php } ?>
        </select>
    </td>
</tr>

<tr>
    <td style="padding:10px;font-weight:bold;">🩺 Dokter</td>
    <td>
        <select name="id_dokter" required
            style="width:100%;padding:10px;border-radius:8px;border:1px solid #ccc;">
            <option value="">-- Pilih Dokter --</option>
            <?php foreach($dokter as $d){ ?>
                <option value="<?= $d->id_dokter; ?>">
                    <?= $d->nama_dokter; ?>
                </option>
            <?php } ?>
        </select>
    </td>
</tr>

<tr>
    <td style="padding:10px;font-weight:bold;">🤒 Keluhan</td>
    <td>
        <textarea name="keluhan_penyakit" required
            style="width:100%;padding:10px;border-radius:8px;border:1px solid #ccc;"
            rows="3"></textarea>
    </td>
</tr>

<tr>
    <td style="padding:10px;font-weight:bold;">📅 Tanggal</td>
    <td>
        <input type="date" name="tanggal_kunjungan" required
            style="width:100%;padding:10px;border-radius:8px;border:1px solid #ccc;">
    </td>
</tr>

<tr>
    <td colspan="2" style="padding:15px;text-align:right;">
        <button type="submit" class="btn-add">
            💾 Simpan Pendaftaran
        </button>
    </td>
</tr>

</table>

</form>

</div>
</div>