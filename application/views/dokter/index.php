<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-user-md text-primary"></i>
                Data Dokter
            </h1>
            <small class="text-muted">Manajemen data dokter rumah sakit</small>
        </div>

        <a href="<?= site_url('dokter/tambah'); ?>" class="btn btn-success shadow-sm">
            <i class="fas fa-plus"></i> Tambah Dokter
        </a>
    </div>

    <!-- ALERT -->
    <?php if ($this->session->flashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <?= $this->session->flashdata('success'); ?>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- CARD -->
    <div class="card shadow border-0">

        <!-- HEADER CARD -->
        <div class="card-header bg-primary text-white py-3">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-list"></i> Daftar Dokter Rumah Sakit
            </h6>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle"
                       id="dataTable"
                       width="100%">

                    <thead class="thead-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Dokter</th>
                            <th>Spesialis</th>
                            <th>Jadwal Praktek</th>
                            <th>No Telepon</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($dokter)) : ?>
                            <?php $no = 1; foreach ($dokter as $d) : ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <strong><?= $d->nama_dokter; ?></strong>
                                    </td>

                                    <td>
                                        <?php
                                        $badge = 'secondary';

                                        if ($d->spesialis == 'Umum') $badge = 'primary';
                                        elseif ($d->spesialis == 'Anak') $badge = 'success';
                                        elseif ($d->spesialis == 'Bedah') $badge = 'danger';
                                        elseif ($d->spesialis == 'Jantung') $badge = 'warning';
                                        elseif ($d->spesialis == 'Kandungan') $badge = 'info';
                                        ?>

                                        <span class="badge badge-<?= $badge; ?>">
                                            <?= $d->spesialis; ?>
                                        </span>
                                    </td>

                                    <td><?= $d->jadwal_praktek; ?></td>

                                    <td><?= $d->no_telepon; ?></td>

                                    <td>

                                        <a href="<?= site_url('dokter/edit/'.$d->id_dokter); ?>"
                                           class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                            Edit
                                        </a>

                                        <a href="<?= site_url('dokter/hapus/'.$d->id_dokter); ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin ingin menghapus data dokter ini?')">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>
                        <?php else : ?>

                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Data dokter belum tersedia
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<style>
/* BACKGROUND HALAMAN */
.container-fluid {
    background: #f4f7ff;
    min-height: 100vh;
    padding-bottom: 30px;
}

/* CARD LEBIH MODERN */
.card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}

/* HEADER CARD */
.card-header {
    border: none;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* TABLE */
.table {
    margin-bottom: 0;
}

.table thead {
    background: #2c3e50 !important;
    color: white;
}

.table thead th {
    border: none !important;
    font-size: 14px;
}

.table tbody tr {
    transition: 0.25s ease;
}

.table-hover tbody tr:hover {
    background: #eaf2ff;
    transform: scale(1.01);
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

/* BADGE */
.badge {
    padding: 6px 10px;
    font-size: 12px;
    border-radius: 10px;
}

/* BUTTON */
.btn {
    border-radius: 10px;
    font-size: 13px;
    padding: 6px 12px;
    transition: 0.2s;
}

.btn:hover {
    transform: translateY(-2px);
}

/* HEADER JUDUL */
h1.h3 {
    font-weight: 700;
}

/* EFFECT HALUS */
.card, .btn {
    transition: all 0.2s ease-in-out;
}
</style>