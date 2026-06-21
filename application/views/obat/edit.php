<div class="edit-page">

<div class="container-fluid mt-4">

    <!-- HEADER -->
    <div class="edit-header shadow-sm">
        <div>
            <h2><i class="fas fa-capsules"></i> Edit Obat</h2>
            <p>Perbarui data obat dengan benar</p>
        </div>
    </div>

    <!-- CARD FORM -->
    <div class="card-edit shadow">

        <form method="post" action="<?= site_url('obat/update'); ?>">

            <input type="hidden" name="id_obat" value="<?= $obat->id_obat; ?>">

            <div class="form-body">

                <div class="form-group">
                    <label>Nama Obat</label>
                    <input type="text" name="nama_obat"
                           value="<?= $obat->nama_obat; ?>"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok"
                           value="<?= $obat->stok; ?>"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga"
                           value="<?= $obat->harga; ?>"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn-update">
                    <i class="fas fa-save"></i> Update Data
                </button>

                <a href="<?= site_url('obat'); ?>" class="btn-back">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</div>

<!-- ================= CSS ================= -->
<style>

/* BACKGROUND (TIDAK PUTIH) */
.edit-page{
    min-height:100vh;
    background:#dfe6e9;
    padding-bottom:40px;
    font-family: Arial;
}

/* HEADER */
.edit-header{
    background:#0984e3;
    color:white;
    padding:20px;
    border-radius:14px;
    margin-bottom:20px;
}

.edit-header h2{
    margin:0;
}

.edit-header p{
    margin:0;
    font-size:14px;
    opacity:0.9;
}

/* CARD FORM */
.card-edit{
    background:#ffffff;
    padding:25px;
    border-radius:14px;
}

/* LABEL */
label{
    font-weight:600;
    margin-bottom:5px;
}

/* INPUT */
.form-control{
    border-radius:10px;
    border:1px solid #dcdde1;
    padding:10px;
}

.form-control:focus{
    border-color:#0984e3;
    box-shadow:0 0 6px rgba(9,132,227,0.3);
}

/* BUTTON UPDATE */
.btn-update{
    background:#00b894;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:10px;
    margin-top:15px;
    font-weight:bold;
    cursor:pointer;
    transition:0.2s;
}

.btn-update:hover{
    background:#019875;
    transform:scale(1.05);
}

/* BUTTON BACK */
.btn-back{
    display:inline-block;
    margin-left:10px;
    padding:10px 18px;
    background:#636e72;
    color:white;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
    transition:0.2s;
}

.btn-back:hover{
    background:#2d3436;
}

</style>