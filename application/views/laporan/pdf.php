<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Pendaftaran Pasien</title>
<style>
    body{ font-family: Arial, sans-serif; margin: 30px; color:#222; }
    h2{ text-align:center; margin-bottom:5px; }
    p.sub{ text-align:center; margin-top:0; color:#666; }
    table{ width:100%; border-collapse:collapse; margin-top:20px; }
    th, td{ border:1px solid #999; padding:8px; font-size:13px; text-align:left; }
    th{ background:#2d3436; color:#fff; }
    tr:nth-child(even){ background:#f7f7f7; }
    .btn-print{
        display:inline-block; margin-bottom:15px; padding:10px 16px;
        background:#0984e3; color:#fff; border:none; border-radius:8px;
        cursor:pointer; font-weight:bold; text-decoration:none;
    }
    @media print{
        .btn-print{ display:none; }
    }
</style>
</head>
<body>

    <button class="btn-print" onclick="window.print()">🖨 Cetak / Simpan sebagai PDF</button>

    <h2>LAPORAN PENDAFTARAN PASIEN</h2>
    <p class="sub">Rumah Sakit Ndayusena Maju Abadi &mdash; Dicetak pada <?= date('d-m-Y H:i'); ?></p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Pasien</th>
            <th>Dokter</th>
            <th>Status</th>
            <th>Tanggal Kunjungan</th>
        </tr>

        <?php if(!empty($pendaftaran)): ?>
            <?php $no=1; foreach($pendaftaran as $p): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $p->nama_pasien ?? '-'; ?></td>
                <td><?= $p->nama_dokter ?? '-'; ?></td>
                <td><?= $p->status; ?></td>
                <td><?= $p->tanggal_kunjungan; ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" style="text-align:center;">Belum ada data pendaftaran</td></tr>
        <?php endif; ?>
    </table>

    <script>
        // Otomatis buka dialog print/save as PDF
        window.onload = function(){ window.print(); };
    </script>

</body>
</html>
