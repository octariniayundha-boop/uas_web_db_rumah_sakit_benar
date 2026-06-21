<div class="container-fluid mt-4">

    <!-- HEADER -->
    <div class="header-box shadow-sm mb-4">
        <div>
            <h2>
                <i class="fas fa-procedures"></i> Data Pasien
            </h2>
            <p>Manajemen data pasien rumah sakit</p>
        </div>

        <a href="<?= site_url('pasien/tambah'); ?>" class="btn-add">
            + Tambah Pasien
        </a>
    </div>

    <!-- CARD -->
    <div class="card-main shadow">

        <div class="card-header-custom">
            Daftar Pasien Rumah Sakit
        </div>

        <div class="card-body">

            <table class="table-custom">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>No Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $no=1; foreach($pasien as $p): ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td class="nama">
                            <?= $p->nama_pasien; ?>
                        </td>

                        <td>
                            <span class="badge-date">
                                <?= $p->tanggal_lahir; ?>
                            </span>
                        </td>

                        <td><?= $p->alamat; ?></td>

                        <td><?= $p->no_telepon; ?></td>

                        <td>
                            <a href="<?= site_url('pasien/edit/'.$p->id_pasien); ?>" class="btn-edit">
                                Edit
                            </a>

                            <a href="<?= site_url('pasien/hapus/'.$p->id_pasien); ?>"
                               onclick="return confirm('Hapus data pasien ini?')"
                               class="btn-delete">
                                Hapus
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

<!-- STYLE BARU (BERWARNA) -->
<style>

body {
    background: #eef3ff;
}

/* HEADER */
.header-box {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    padding: 20px;
    border-radius: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-box h2 {
    margin: 0;
    font-weight: bold;
}

.header-box p {
    margin: 0;
    font-size: 13px;
    opacity: 0.9;
}

/* BUTTON ADD */
.btn-add {
    background: white;
    color: #00a8ff;
    padding: 10px 16px;
    border-radius: 10px;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
}

.btn-add:hover {
    background: #e6f7ff;
    transform: scale(1.05);
}

/* CARD */
.card-main {
    background: white;
    border-radius: 16px;
    overflow: hidden;
}

/* HEADER CARD */
.card-header-custom {
    background: #2f3542;
    color: white;
    padding: 12px;
    font-weight: bold;
}

/* TABLE */
.table-custom {
    width: 100%;
    border-collapse: collapse;
}

.table-custom th {
    background: #3742fa;
    color: white;
    padding: 12px;
    text-align: left;
}

.table-custom td {
    padding: 12px;
    border-bottom: 1px solid #f1f1f1;
}

/* HOVER */
.table-custom tbody tr:hover {
    background: #f0f7ff;
    transition: 0.2s;
}

/* BADGE TANGGAL */
.badge-date {
    background: #ffeaa7;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 12px;
}

/* NAMA */
.nama {
    font-weight: bold;
}

/* BUTTON EDIT */
.btn-edit {
    background: #ffa502;
    color: white;
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
}

/* BUTTON HAPUS */
.btn-delete {
    background: #ff4757;
    color: white;
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
}

.btn-edit:hover,
.btn-delete:hover {
    opacity: 0.8;
}
</style>