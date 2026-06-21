<div class="container-fluid">

    <!-- Welcome -->
    <div class="row mb-4">
        <div class="col-lg-12">

            <div class="card shadow border-left-primary">
                <div class="card-body">

                    <h2 class="text-primary">
                        <i class="fas fa-hospital"></i>
                        Sistem Informasi Rumah Sakit
                    </h2>

                    <p class="mb-0">
                        Selamat datang di Dashboard Admin Rumah Sakit
                    </p>

                </div>
            </div>

        </div>
    </div>

    <!-- Statistik -->
    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Dokter
                            </div>

                            <div class="h3 mb-0 font-weight-bold text-gray-800">
                                <?= $jumlah_dokter ?>
                            </div>
                        </div>

                        <div class="col-auto">
                            <i class="fas fa-user-md fa-3x text-gray-300"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100">
                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pasien
                            </div>

                            <div class="h3 mb-0 font-weight-bold text-gray-800">
                                <?= $jumlah_pasien ?>
                            </div>
                        </div>

                        <div class="col-auto">
                            <i class="fas fa-procedures fa-3x text-gray-300"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100">
                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Obat
                            </div>

                            <div class="h3 mb-0 font-weight-bold text-gray-800">
                                <?= $jumlah_obat ?>
                            </div>
                        </div>

                        <div class="col-auto">
                            <i class="fas fa-pills fa-3x text-gray-300"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100">
                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Pendaftaran
                            </div>

                            <div class="h3 mb-0 font-weight-bold text-gray-800">
                                <?= $jumlah_pendaftaran ?>
                            </div>
                        </div>

                        <div class="col-auto">
                            <i class="fas fa-notes-medical fa-3x text-gray-300"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- Rekam Medis -->
    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-info shadow h-100">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Rekam Medis
                            </div>

                            <div class="h3 mb-0 font-weight-bold text-gray-800">
                                <?= $jumlah_rekammedis ?>
                            </div>

                        </div>

                        <div class="col-auto">
                            <i class="fas fa-file-medical fa-3x text-gray-300"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Grafik -->
    <div class="row">

        <div class="col-lg-8">

            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Statistik Rumah Sakit
                    </h6>
                </div>

                <div class="card-body">

                    <canvas id="chartRumahSakit"></canvas>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        Informasi Sistem
                    </h6>
                </div>

                <div class="card-body">

                    <p>
                        <i class="fas fa-user-md text-primary"></i>
                        Dokter : <?= $jumlah_dokter ?>
                    </p>

                    <p>
                        <i class="fas fa-procedures text-success"></i>
                        Pasien : <?= $jumlah_pasien ?>
                    </p>

                    <p>
                        <i class="fas fa-pills text-warning"></i>
                        Obat : <?= $jumlah_obat ?>
                    </p>

                    <p>
                        <i class="fas fa-file-medical text-info"></i>
                        Rekam Medis : <?= $jumlah_rekammedis ?>
                    </p>

                    <p>
                        <i class="fas fa-notes-medical text-danger"></i>
                        Pendaftaran : <?= $jumlah_pendaftaran ?>
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- Tabel -->
    <div class="row">

        <div class="col-lg-6">

            <div class="card shadow mb-4">

                <div class="card-header py-3 bg-primary text-white">
                    Data Dokter Terbaru
                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Dokter</th>
                                <th>Spesialis</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if(!empty($dokter)){ ?>

                            <?php $no=1; foreach($dokter as $d){ ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $d->nama_dokter ?></td>
                                <td><?= $d->spesialis ?></td>
                            </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="3" class="text-center">
                                    Belum ada data dokter
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card shadow mb-4">

                <div class="card-header py-3 bg-success text-white">
                    Data Pasien Terbaru
                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pasien</th>
                                <th>No Telepon</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if(!empty($pasien)){ ?>

                            <?php $no=1; foreach($pasien as $p){ ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $p->nama_pasien ?></td>
                                <td><?= $p->no_telepon ?></td>
                            </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="3" class="text-center">
                                    Belum ada data pasien
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

var ctx = document.getElementById('chartRumahSakit');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'Dokter',
            'Pasien',
            'Obat',
            'Pendaftaran',
            'Rekam Medis'
        ],

        datasets: [{
            label: 'Jumlah Data',
            data: [
                <?= $jumlah_dokter ?>,
                <?= $jumlah_pasien ?>,
                <?= $jumlah_obat ?>,
                <?= $jumlah_pendaftaran ?>,
                <?= $jumlah_rekammedis ?>
            ],
            borderWidth: 1
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false
    }

});

</script>

<style>
#chartRumahSakit{
    height:350px !important;
}
</style>