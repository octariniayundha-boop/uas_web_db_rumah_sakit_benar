<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow mb-4">

                <div class="card-header bg-warning text-dark">

                    <h4 class="mb-0">
                        <i class="fas fa-edit"></i>
                        Edit Data Dokter
                    </h4>

                </div>

                <div class="card-body">

                    <form method="post">

                        <div class="form-group">
                            <label>Nama Dokter</label>

                            <input type="text"
                                   name="nama_dokter"
                                   class="form-control"
                                   value="<?= $dokter->nama_dokter; ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Spesialis</label>

                            <select name="spesialis"
                                    class="form-control"
                                    required>

                                <option value="Umum" <?= ($dokter->spesialis=='Umum')?'selected':''; ?>>Umum</option>

                                <option value="Anak" <?= ($dokter->spesialis=='Anak')?'selected':''; ?>>Anak</option>

                                <option value="Bedah" <?= ($dokter->spesialis=='Bedah')?'selected':''; ?>>Bedah</option>

                                <option value="Kandungan" <?= ($dokter->spesialis=='Kandungan')?'selected':''; ?>>Kandungan</option>

                                <option value="Jantung" <?= ($dokter->spesialis=='Jantung')?'selected':''; ?>>Jantung</option>

                            </select>

                        </div>

                        <div class="form-group">
                            <label>Jadwal Praktek</label>

                            <input type="text"
                                   name="jadwal_praktek"
                                   class="form-control"
                                   value="<?= $dokter->jadwal_praktek; ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>No Telepon</label>

                            <input type="text"
                                   name="no_telepon"
                                   class="form-control"
                                   value="<?= $dokter->no_telepon; ?>"
                                   required>
                        </div>

                        <hr>

                        <button type="submit"
                                class="btn btn-warning">

                            <i class="fas fa-save"></i>
                            Update Data

                        </button>

                        <a href="<?= site_url('dokter'); ?>"
                           class="btn btn-secondary">

                            <i class="fas fa-arrow-left"></i>
                            Kembali

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>