<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-users"></i> Data Pendaftaran Pasien (UAS)</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>ID Pasien</th>
                            <th>Keluhan Penyakit</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Jam</th>
                            <th>Dokter Spesialis</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($pendaftaran)): ?>
                            <?php $no = 1; foreach($pendaftaran as $row): ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="text-center"><strong><?= $row['id_pasien']; ?></strong></td>
                                <td><?= $row['keluhan_penyakit']; ?></td>
                                <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal_kunjungan'])); ?></td>
                                <td class="text-center"><?= $row['jam_kunjungan']; ?></td>
                                <td>
                                    <strong><?= $row['nama_dokter']; ?></strong><br>
                                    <small class="text-muted"><?= $row['spesialis']; ?></small>
                                </td>
                                <td class="text-center">
                                    <?php if($row['status'] == 'disetujui'): ?>
                                        <span class="badge bg-success text-white p-2">Disetujui</span>
                                    <?php elseif($row['status'] == 'ditolak'): ?>
                                        <span class="badge bg-danger text-white p-2">Ditolak</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark p-2">Dalam Proses</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data pendaftaran.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>