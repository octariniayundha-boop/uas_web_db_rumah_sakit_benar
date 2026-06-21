<div class="container-fluid mt-4">

<!-- HEADER -->
<div class="header-box">
    <div>
        <h2>📋 Rekam Medis</h2>
        <p>Data pemeriksaan pasien rumah sakit</p>
    </div>
</div>

<!-- STAT CARD -->
<div class="stat-row">

    <div class="stat-card blue">
        <h3><?= count($rekam); ?></h3>
        <p>Total Rekam Medis</p>
    </div>

</div>

<!-- BUTTON -->
<a href="<?= site_url('rekam_medis/tambah'); ?>" class="btn-add">
    + Tambah Rekam Medis
</a>

<!-- TABLE CARD -->
<div class="card-box">

<table>

    <thead>
        <tr>
            <th>No</th>
            <th>Pasien</th>
            <th>Dokter</th>
            <th>Tanggal</th>
            <th>Keluhan</th>
            <th>Diagnosa</th>
            <th>Tindakan</th>
        </tr>
    </thead>

    <tbody>

    <?php if(!empty($rekam)) { ?>
        <?php $no=1; foreach($rekam as $r): ?>
        <tr>
            <td><?= $no++; ?></td>

            <td><span class="badge pasien"><?= $r->nama_pasien; ?></span></td>
            <td><span class="badge dokter"><?= $r->nama_dokter; ?></span></td>
            <td><?= $r->tanggal; ?></td>
            <td><?= $r->keluhan; ?></td>
            <td><span class="badge diagnosa"><?= $r->diagnosa; ?></span></td>
            <td><?= $r->tindakan; ?></td>
        </tr>
        <?php endforeach; ?>
    <?php } else { ?>
        <tr>
            <td colspan="7" class="empty">Belum ada data rekam medis</td>
        </tr>
    <?php } ?>

    </tbody>

</table>

</div>
</div>

<!-- ================= CSS ================= -->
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

/* STAT CARD */
.stat-row{
    display:flex;
    gap:15px;
    margin-bottom:15px;
}

.stat-card{
    flex:1;
    background:white;
    padding:15px;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
    text-align:center;
}

.stat-card.blue{
    border-left:5px solid #0984e3;
}

.stat-card h3{
    margin:0;
    font-size:24px;
    color:#2d3436;
}

.stat-card p{
    margin:5px 0 0;
    color:#636e72;
}

/* BUTTON */
.btn-add{
    display:inline-block;
    background:#00b894;
    color:white;
    padding:10px 15px;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
    margin-bottom:12px;
}

.btn-add:hover{
    background:#019875;
}

/* TABLE CARD */
.card-box{
    background:white;
    padding:15px;
    border-radius:14px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    font-size:14px;
}

thead th{
    background:#6c5ce7;
    color:white;
    padding:12px;
    text-align:left;
}

tbody td{
    padding:12px;
    border-bottom:1px solid #eee;
}

tbody tr:hover{
    background:#f1f6ff;
}

/* BADGE */
.badge{
    padding:5px 8px;
    border-radius:6px;
    font-size:12px;
}

.badge.pasien{
    background:#74b9ff;
    color:white;
}

.badge.dokter{
    background:#55efc4;
    color:#000;
}

.badge.diagnosa{
    background:#ffeaa7;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:20px;
    color:#999;
}

</style>