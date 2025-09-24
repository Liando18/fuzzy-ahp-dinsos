<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Head -->
    <?php include 'app/view/layout/head.php' ?>
    <!-- \Head -->
</head>

<body style="background-color: #fff; font-family: 'Times New Roman', Times, serif;">
    <!-- Contoller -->
    <?php include 'app/controller/report/cetak_laporan.php' ?>
    <!-- \Controller -->

    <div class="container-fluid">
        <div class="row">
            <div class="col-12 mt-2 mb-4">
                <div class="row d-flex justify-content-center ">
                    <div class="col-sm-2 col-md-2">
                        <img src="assets/imgs/logo.png" class="d-block mx-auto" width="100" height="100" alt="Logo" />
                    </div>
                    <div class="col-sm-8 col-md-8">
                        <h1 class="text-uppercase text-center fw-bolder mt-3">
                            <?= $dataProject['project'] ?>
                        </h1>
                        <h5 class="text-center fst-italic">
                            Jl. Delima No.5, Ujung Gurun, Kecamatan Padang Barat, Kota Padang, Sumatera Barat
                        </h5>
                    </div>
                    <div class="col-sm-2 col-md-2">
                        <img src="assets/imgs/logo-padang.png" class="d-block mx-auto" width="100" height="100" alt="Logo" />
                    </div>
                </div>
                <hr>
            </div>
            <div class="col-12 mb-4 mt-1">
                <h4 class="text-center fw-bolder">
                    Masyarakat Penerima Bantuan Sosial Pada Periode <?= $periode == 1 ? 'I' : 'II' ?> Tahun <?= $tahun ?>
                </h4>
            </div>
            <div class="col-12 mb-5">
                <div>
                    <table class="table text-center align-middle table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($queryNilai)) : ?>
                                <?php $no = 1; ?>
                                <?php foreach ($hasilRanking as $row): ?>
                                    <?php if ($no <= $jumlah) : ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $row['nik'] ?></td>
                                            <td><?= $row['nama'] ?></td>
                                        </tr>
                                    <?php endif ?>
                                <?php endforeach ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="<?= mysqli_num_rows($queryKriteria) + 3 ?>">Data belum ada</td>
                                </tr>
                            <?php endif; ?>
                            <tr></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-12">
                <div class="d-flex justify-content-end">
                    <div class="d-block">
                        <p>Padang, <?= $fungsi->TanggalIndo(date('Y-m-d')) ?></p>
                        <p style="margin-top: -15px;">Kepala Dinas Sosial Kota Padang</p>
                        <br>
                        <br>
                        <br>
                        <p class="fw-bolder">
                            <span class="text-decoration-underline"><?= $dataKepala['nama_pengguna'] ?></span> <br>
                            NIP. <?= $dataKepala['username'] ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script -->
    <?php include 'app/view/layout/script.php' ?>
    <script>
        window.print()
    </script>
    <!-- \Script -->
</body>

</html>