<div class="container-fluid mt-4">

<div class="header-box">
    <div>
        <h2>📊 Laporan Rumah Sakit</h2>
        <p>Dashboard laporan pasien</p>
    </div>

    <div>
        <a href="<?= site_url('laporan/export_csv'); ?>" class="btn-add">
            ⬇ Download CSV
        </a>
        <a href="<?= site_url('laporan/export_pdf'); ?>" class="btn-add" target="_blank" style="margin-left:8px;background:#6c5ce7;">
            🖨 Unduh PDF
        </a>
    </div>
</div>

<!-- STATISTIK -->
<div class="dashboard">

    <div class="card blue">
        <h2><?= $total_daftar; ?></h2>
        <p>Total Pendaftaran</p>
    </div>

    <div class="card green">
        <h2><?= $total_diterima; ?></h2>
        <p>Pasien Diterima</p>
    </div>

    <div class="card red">
        <h2><?= $total_ditolak; ?></h2>
        <p>Pasien Ditolak</p>
    </div>

</div>

<!-- TABEL LAPORAN -->
<div class="card-table">
<table>
<tr>
    <th>No</th>
    <th>Jenis / Data</th>
    <th>Tanggal</th>
    <th>Status File</th>
</tr>

<?php $no=1; foreach($laporan as $l): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $l->jenis_laporan; ?></td>
    <td><?= $l->tanggal_cetak; ?></td>
    <td><?= $l->file_laporan; ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>

</div>

<style>

body{
    background:#f1f2f6;
    font-family:Arial;
}

.header-box{
    background:#0984e3;
    color:white;
    padding:18px;
    border-radius:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.btn-add{
    background:#00b894;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
}

.dashboard{
    display:flex;
    gap:15px;
    margin:15px 0;
}

.card{
    flex:1;
    padding:20px;
    border-radius:12px;
    color:white;
    text-align:center;
}

.blue{background:#0984e3;}
.green{background:#00b894;}
.red{background:#e74c3c;}

.card-table{
    background:white;
    padding:15px;
    border-radius:12px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2d3436;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    border-bottom:1px solid #eee;
}

</style>