<!DOCTYPE html>
<html>
<head>
    <title>Form Pendaftaran Pasien</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #e0f7fa, #fce4ec);
            font-family: 'Segoe UI', sans-serif;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
            padding: 25px;
            text-align: center;
        }

        .header h4 {
            margin: 0;
            font-weight: bold;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px;
        }

        label {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .btn-custom {
            border-radius: 10px;
            padding: 10px;
            font-weight: 600;
        }

        .btn-success {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            border: none;
        }

        .btn-secondary {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card card-custom">

                <!-- HEADER -->
                <div class="header">
                    <h4>📝 Form Pendaftaran Pasien</h4>
                    <p class="mb-0">Silakan isi data kunjungan dengan lengkap</p>
                </div>

                <div class="card-body p-4">

                    <!-- FORM -->
                    <form method="post" action="<?= base_url('user/form'); ?>">

                        <!-- NAMA -->
                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_pasien" class="form-control"
                                value="<?= $pasien->nama_pasien ?? ''; ?>" required>
                        </div>

                        <!-- TANGGAL LAHIR -->
                        <div class="mb-3">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="<?= $pasien->tanggal_lahir ?? ''; ?>" required>
                        </div>

                        <!-- ALAMAT -->
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" required><?= $pasien->alamat ?? ''; ?></textarea>
                        </div>

                        <!-- TELEPON -->
                        <div class="mb-3">
                            <label>No Telepon</label>
                            <input type="text" name="no_telepon" class="form-control"
                                value="<?= $pasien->no_telepon ?? ''; ?>" required>
                        </div>

                        <!-- DOKTER -->
                        <div class="mb-3">
                            <label>Pilih Dokter</label>
                            <select name="id_dokter" class="form-select" required>
                                <option value="">-- Pilih Dokter --</option>
                                <?php foreach($list_dokter as $d): ?>
                                    <option value="<?= $d->id_dokter; ?>">
                                        <?= $d->nama_dokter; ?> - <?= $d->spesialis; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- KELUHAN -->
                        <div class="mb-3">
                            <label>Keluhan</label>
                            <textarea name="keluhan" class="form-control" rows="3" placeholder="Tuliskan keluhan Anda..." required></textarea>
                        </div>

                        <!-- TANGGAL & JAM -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Kunjungan</label>
                                <input type="date" name="tanggal_kunjungan" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Jam Kunjungan</label>
                                <input type="time" name="jam_kunjungan" class="form-control" required>
                            </div>
                        </div>

                        <!-- BUTTON -->
                        <button type="submit" name="submit" class="btn btn-success btn-custom w-100">
                            💾 Simpan Pendaftaran
                        </button>

                        <a href="<?= base_url('user'); ?>" class="btn btn-secondary w-100 mt-2">
                            ⬅ Kembali ke Dashboard
                        </a>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

</body>
</html>