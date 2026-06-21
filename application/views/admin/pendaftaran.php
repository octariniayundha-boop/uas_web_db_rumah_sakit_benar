<!DOCTYPE html>
<html>
<head>
    <title>Data Pendaftaran Pasien</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-4">

    <h3 class="mb-3">📋 Data Pendaftaran Pasien</h3>

    <div class="card p-3">

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Tanggal</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(!empty($data)) : ?>
                    <?php $no = 1; foreach($data as $row) : ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row->nama_pasien; ?></td>
                            <td><?= $row->nama_dokter; ?> (<?= $row->spesialis; ?>)</td>
                            <td><?= $row->tanggal_kunjungan; ?></td>
                            <td><?= $row->keluhan_penyakit; ?></td>
                            <td>
                                <?php if($row->status == 'dalam proses') : ?>
                                    <span class="badge bg-warning text-dark">Proses</span>
                                <?php elseif($row->status == 'disetujui') : ?>
                                    <span class="badge bg-success">Disetujui</span>
                                <?php else : ?>
                                    <span class="badge bg-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6">Belum ada data pendaftaran</td>
                    </tr>
                <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

</div>

</body>
</html>