<div class="container-fluid mt-4">

<!-- HEADER -->
<div class="header-box">
    <div>
        <h2>➕ Tambah Laporan</h2>
        <p>Manajemen data laporan rumah sakit</p>
    </div>
</div>

<!-- CARD WRAPPER -->
<div class="card-table" style="max-width:600px; margin:auto;">

    <form action="<?= site_url('laporan/simpan'); ?>" method="post">

        <table style="width:100%; border-collapse:collapse;">

            <tr>
                <td style="padding:10px; font-weight:bold;">📌 Jenis Laporan</td>
                <td>
                    <input type="text" name="jenis_laporan" required
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px;">
                </td>
            </tr>

            <tr>
                <td style="padding:10px; font-weight:bold;">📁 File Laporan</td>
                <td>
                    <input type="text" name="file_laporan"
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px;">
                </td>
            </tr>

            <tr>
                <td colspan="2" style="padding:15px; text-align:right;">
                    <button type="submit" class="btn-add">
                        💾 Simpan Laporan
                    </button>
                </td>
            </tr>

        </table>

    </form>

</div>

</div>