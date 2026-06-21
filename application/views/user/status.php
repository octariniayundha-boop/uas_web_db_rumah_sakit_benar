<!DOCTYPE html>
<html>
<head>
    <title>Status Pendaftaran</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        .table thead {
            background: #343a40;
            color: white;
        }

        .badge-status {
            padding: 6px 10px;
            border-radius: 10px;
            font-size: 12px;
        }

        .proses {
            background: #ffc107;
            color: black;
        }

        .setuju {
            background: #28a745;
            color: white;
        }

        .tolak {
            background: #dc3545;
            color: white;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header">
        <h3>📊 Status Pendaftaran</h3>
        <p>Lihat riwayat dan status pendaftaran Anda</p>
    </div>

    <!-- TABLE -->
    <div class="card p-3">

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Keluhan</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php if(!empty($data)) : ?>
                    <?php $no = 1; foreach($data as $row) : ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row->keluhan_penyakit; ?></td>
                            <td><?= $row->tanggal_kunjungan; ?></td>
                            <td><?= $row->jam_kunjungan; ?></td>
                            <td>
                                <?php if($row->status == 'dalam proses') : ?>
                                    <span class="badge-status proses">⏳ Dalam Proses</span>

                                <?php elseif($row->status == 'disetujui') : ?>
                                    <span class="badge-status setuju">✔ Disetujui</span>

                                <?php else : ?>
                                    <span class="badge-status tolak">✖ Ditolak</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5">Belum ada data pendaftaran</td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>
        </div>

        <a href="<?= base_url('user'); ?>" class="btn btn-secondary mt-3">
            ⬅ Kembali ke Dashboard
        </a>

    </div>

</div>

</body>
</html>