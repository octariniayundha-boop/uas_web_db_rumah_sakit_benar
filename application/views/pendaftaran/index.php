<div class="container-fluid mt-4">

<!-- HEADER -->
<div class="header-box">
    <div>
        <h2>📋 Data Pendaftaran</h2>
        <p>Manajemen pendaftaran pasien rumah sakit</p>
    </div>

    <a href="<?= site_url('pendaftaran/tambah'); ?>" class="btn-add">
        + Tambah Pendaftaran
    </a>
</div>

<!-- TABLE CARD -->
<div class="card-table">

<table>

<thead>
<tr>
    <th>No</th>
    <th>Nama Pasien</th>
    <th>Dokter</th>
    <th>Keluhan</th>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($pendaftaran as $p): ?>

<tr>

<td><?= $no++; ?></td>

<td><b><?= $p->nama_pasien; ?></b></td>

<td><?= $p->nama_dokter; ?></td>

<td class="keluhan">
    <?= $p->keluhan_penyakit; ?>
</td>

<td><?= $p->tanggal_kunjungan; ?></td>

<td><?= $p->jam_kunjungan ?? '-'; ?></td>

<td>
    <?php if($p->status == 'dalam proses'){ ?>
        <span class="badge yellow">Dalam Proses</span>
    <?php } elseif($p->status == 'disetujui'){ ?>
        <span class="badge green">Disetujui</span>
    <?php } else { ?>
        <span class="badge red">Ditolak</span>
    <?php } ?>
</td>

<td class="aksi">

    <a href="<?= site_url('pendaftaran/edit/'.$p->id_pendaftaran); ?>" class="btn edit">Edit</a>

    <a href="<?= site_url('pendaftaran/setujui/'.$p->id_pendaftaran); ?>" class="btn accept">Setujui</a>

    <a href="<?= site_url('pendaftaran/tolak/'.$p->id_pendaftaran); ?>" class="btn reject">Tolak</a>

    <a href="<?= site_url('pendaftaran/hapus/'.$p->id_pendaftaran); ?>"
       class="btn delete"
       onclick="return confirm('Hapus data ini?')">
       Hapus
    </a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<!-- ================= CSS MODERN ================= -->
<style>

body{
    background:#f1f2f6;
    font-family:Arial;
}

/* HEADER */
.header-box{
    background:#0984e3;
    color:white;
    padding:18px;
    border-radius:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.btn-add{
    background:#00b894;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
}

/* TABLE CARD */
.card-table{
    background:white;
    padding:10px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    overflow:auto;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#2d3436;
    color:white;
}

th, td{
    padding:10px;
    border-bottom:1px solid #eee;
    font-size:13px;
}

tr:hover{
    background:#f8f9fa;
}

/* KELUHAN */
.keluhan{
    max-width:250px;
}

/* BADGE STATUS */
.badge{
    padding:5px 10px;
    border-radius:8px;
    color:white;
    font-size:12px;
}

.yellow{ background:#f1c40f; color:black; }
.green{ background:#00b894; }
.red{ background:#e74c3c; }

/* BUTTON ACTION */
.aksi{
    display:flex;
    gap:5px;
    flex-wrap:wrap;
}

.btn{
    padding:5px 8px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    color:white;
}

.edit{ background:#0984e3; }
.accept{ background:#00b894; }
.reject{ background:#e67e22; }
.delete{ background:#e74c3c; }

.btn:hover{
    opacity:0.8;
}

</style>