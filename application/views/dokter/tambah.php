<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow mb-4">

                <div class="card-header bg-success text-white">

                    <h4 class="mb-0">
                        <i class="fas fa-user-md"></i>
                        Tambah Data Dokter
                    </h4>

                </div>

                <div class="card-body">

                    <form method="post">

                        <div class="form-group">
                            <label>Nama Dokter</label>

                            <input type="text"
                                   name="nama_dokter"
                                   class="form-control"
                                   placeholder="Masukkan Nama Dokter"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Spesialis</label>

                            <select name="spesialis"
                                    class="form-control"
                                    required>

                                <option value="">-- Pilih Spesialis --</option>
                                <option>Umum</option>
                                <option>Anak</option>
                                <option>Bedah</option>
                                <option>Kandungan</option>
                                <option>Jantung</option>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jadwal Praktek</label>

                            <input type="text"
                                   name="jadwal_praktek"
                                   class="form-control"
                                   placeholder="Contoh : Senin-Jumat 08:00-15:00"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>No Telepon</label>

                            <input type="text"
                                   name="no_telepon"
                                   class="form-control"
                                   placeholder="08xxxxxxxxxx"
                                   required>
                        </div>

                        <hr>

                        <button type="submit"
                                class="btn btn-success">

                            <i class="fas fa-save"></i>
                            Simpan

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