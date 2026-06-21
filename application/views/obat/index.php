<div class="container-fluid mt-4">

    <!-- HEADER -->
    <div class="header-box">
        <div>
            <h2><i class="fas fa-pills"></i> Data Obat</h2>
            <p>Manajemen data obat rumah sakit</p>
        </div>

        <a href="<?= site_url('obat/tambah'); ?>" class="btn-add">
            + Tambah Obat
        </a>
    </div>

    <!-- GRID CARD (COMPACT) -->
    <div class="row">

        <?php foreach($obat as $o): ?>

        <div class="col-md-3 mb-3">

            <div class="card-obat">

                <h5><?= $o->nama_obat; ?></h5>

                <div class="info">

                    <div class="box stok">
                        <small>Stok</small><br>
                        <b><?= $o->stok; ?></b>
                    </div>

                    <div class="box harga">
                        <small>Harga</small><br>
                        <b>Rp <?= number_format($o->harga,0,',','.'); ?></b>
                    </div>

                </div>

                <div class="action">
                    <a href="<?= site_url('obat/edit/'.$o->id_obat); ?>" class="btn-edit">Edit</a>

                    <a href="<?= site_url('obat/hapus/'.$o->id_obat); ?>"
                       class="btn-delete"
                       onclick="return confirm('Yakin hapus obat ini?')">
                        Hapus
                    </a>
                </div>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>

<!-- ================= CSS ================= -->
<style>

body{
    background:#dfe6e9;
    font-family: Arial;
}

/* HEADER */
.header-box{
    background:#0984e3;
    color:white;
    padding:15px 20px;
    border-radius:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header-box h2{
    margin:0;
    font-size:20px;
}

.header-box p{
    margin:0;
    font-size:12px;
    opacity:0.9;
}

/* BUTTON ADD */
.btn-add{
    background:#00b894;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
    font-size:13px;
}

/* CARD OBAT (KECIL) */
.card-obat{
    background:white;
    padding:15px;
    border-radius:12px;
    box-shadow:0 3px 8px rgba(0,0,0,0.08);
    transition:0.2s;
    text-align:center;
}

.card-obat:hover{
    transform:translateY(-3px);
}

/* TITLE */
.card-obat h5{
    margin-bottom:10px;
    font-size:16px;
    color:#2d3436;
}

/* INFO BOX */
.info{
    display:flex;
    justify-content:space-between;
    margin-bottom:12px;
}

/* BOX KECIL */
.box{
    width:48%;
    padding:8px;
    border-radius:8px;
    color:white;
    font-size:12px;
}

/* WARNA */
.stok{
    background:#6c5ce7;
}

.harga{
    background:#fd79a8;
}

/* BUTTON */
.action{
    display:flex;
    justify-content:space-between;
}

.btn-edit{
    background:#f1c40f;
    color:black;
    padding:6px 8px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    width:48%;
    font-weight:bold;
}

.btn-delete{
    background:#e74c3c;
    color:white;
    padding:6px 8px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    width:48%;
    font-weight:bold;
}

/* GRID RAPI */
.col-md-3{
    padding-left:8px;
    padding-right:8px;
}

</style>