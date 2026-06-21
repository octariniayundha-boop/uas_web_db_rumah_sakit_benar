<div class="container-fluid mt-4">

<!-- STYLE -->
<style>
body{
    background:#f1f2f6;
    font-family:Arial;
}

.header-box{
    background:linear-gradient(135deg,#0984e3,#6c5ce7);
    color:white;
    padding:18px;
    border-radius:12px;
    margin-bottom:15px;
}

.card-table{
    background:white;
    padding:15px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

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

input{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    box-sizing:border-box;
}

label{
    font-weight:bold;
}
</style>

<!-- HEADER -->
<div class="header-box">
    <h2>💊 Tambah Obat</h2>
    <p>Form input data obat rumah sakit</p>
</div>

<!-- FORM -->
<div class="card-table" style="max-width:600px; margin:auto;">

<form action="<?= site_url('obat/simpan'); ?>" method="post">

<table style="width:100%; border-collapse:collapse;">

<!-- NAMA OBAT -->
<tr>
    <td style="padding:10px;">💊 Nama Obat</td>
    <td>
        <input type="text" name="nama_obat" required placeholder="Contoh: Paracetamol">
    </td>
</tr>

<!-- STOK -->
<tr>
    <td style="padding:10px;">📦 Stok</td>
    <td>
        <input type="number" name="stok" required placeholder="Contoh: 100">
    </td>
</tr>

<!-- HARGA -->
<tr>
    <td style="padding:10px;">💰 Harga</td>
    <td>
        <input type="number" name="harga" required placeholder="Contoh: 5000">
    </td>
</tr>

<!-- BUTTON -->
<tr>
    <td colspan="2" style="padding:15px; text-align:right;">
        <a href="<?= site_url('obat'); ?>" class="btn-add" style="background:#636e72;">
            ↩ Kembali
        </a>

        <button type="submit" class="btn-add">
            💾 Simpan
        </button>
    </td>
</tr>

</table>

</form>

</div>
</div>