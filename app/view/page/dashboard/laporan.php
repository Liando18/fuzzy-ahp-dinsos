<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Head -->
    <?php include 'app/view/layout/head.php' ?>
    <!-- \Head -->
</head>

<body>

    <!-- Controller -->
    <?php include 'app/controller/dashboard/spk_fahap.php' ?>
    <!-- \Controller -->

    <!-- Loading -->
    <?php include 'app/view/layout/loading.php' ?>
    <!-- Loading -->

    <!-- App -->
    <div class="page-wrapper">
        <!-- Navbar -->
        <?php include 'app/view/layout/navbar.php' ?>
        <!-- \Navbar -->

        <!-- Main -->
        <div class="main-container">
            <!-- Sidebar -->
            <?php include 'app/view/layout/sidebar.php' ?>
            <!-- \Sidebar -->

            <!-- Content -->
            <div class="app-container">
                <!--  Header -->
                <div class="app-hero-header d-flex align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <i class="<?= $dataPage['icon'] ?> lh-1 pe-3 me-3 border-end"></i>
                            <a href="?p=<?= $page ?>"><?= $dataPage['panel'] ?></a>
                        </li>
                        <li class="breadcrumb-item text-primary" aria-current="page">
                            <?= $dataPage['page'] ?>
                        </li>
                    </ol>
                </div>
                <!-- \Header -->

                <!-- Body -->
                <div class="app-body">
                    <div class="row gx-3 mb-3">
                        <div class="col-12">
                            <h2 class="fw-bolder">
                                <?= $dataPage['page'] ?>
                            </h2>
                            <!-- <pre>
                                <?= print_r($queryNilai) ?>
                            </pre> -->
                        </div>
                    </div>
                    <?php if (!empty($msg_text) or !empty($msg_type)) : ?>
                        <div class="row gx-3">
                            <div class="col-12">
                                <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show" role="alert">
                                    <strong><?= $msg_text ?></strong>
                                    <?php unset($_SESSION['msg_text']) ?>
                                    <?php unset($_SESSION['msg_type']) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                    <div class="row gx-3">
                        <div class="col-12">
                            <div class="card mb-3 shadow">
                                <div class="card-body">
                                    <form method="post" class="row">
                                        <div class="col-6 mb-3">
                                            <label class="form-label">Periode</label>
                                            <select name="periode" class="form-control">
                                                <option value="" disabled selected>Pilih</option>
                                                <option value="1" <?= $periode == "1" ? 'selected' : '' ?>>I</option>
                                                <option value="2" <?= $periode == "2" ? 'selected' : '' ?>>II</option>
                                            </select>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="form-label">Tahun</label>
                                            <select name="tahun" class="form-control">
                                                <option value="" disabled selected>Pilih</option>
                                                <?php for ($i = 2020; $i <= 2025; $i++) : ?>
                                                    <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>><?= $i ?></option>
                                                <?php endfor ?>
                                            </select>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="form-label">Jumlah Penerima</label>
                                            <input type="number" class="form-control" name="jumlah" required value="<?= $jumlah ?>">
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary" name="cek">Cek Data</button>
                                            <?php if (isset($_POST['cek'])) : ?>
                                                <?php if (!empty($queryNilai)) : ?>
                                                    <a href="?r=Laporan&periode=<?= $periode ?>&tahun=<?= $tahun ?>&jumlah=<?= $jumlah ?>" target="_blank" class="btn btn-success">Cetak</a>
                                                <?php endif ?>
                                            <?php endif ?>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php if (isset($_POST['cek'])) : ?>
                            <?php if (!empty($queryNilai)) : ?>
                                <div class="col-12">
                                    <div class="card mb-3 shadow">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover text-center align-middle">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>NIK</th>
                                                            <th>Nama</th>
                                                            <th>Total Nilai</th>
                                                            <th>Ranking</th>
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
                                                                        <td><?= $row['total'] ?></td>
                                                                        <td><?= $row['rank'] ?></td>
                                                                    </tr>
                                                                <?php endif ?>
                                                            <?php endforeach ?>
                                                        <?php else : ?>
                                                            <tr>
                                                                <td colspan="<?= mysqli_num_rows($queryKriteria) + 3 ?>">Data belum ada</td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="card mb-3 shadow">
                                        <div class="card-body">
                                            <h6 class="text-center">Belum ada penilaian pada periode <?= $periode ?> tahun <?= $tahun ?></h6>
                                        </div>
                                    </div>
                                </div>
                            <?php endif ?>
                        <?php endif ?>
                    </div>
                </div>
                <!-- \Body -->

                <!-- Footer -->
                <?php include 'app/view/layout/footer.php' ?>
                <!-- \Footer -->
            </div>
            <!-- \Content -->
        </div>
        <!-- \Main -->
    </div>
    <!-- \App -->

    <!-- Script -->
    <?php include 'app/view/layout/script.php' ?>
    <!-- \Script -->
</body>

</html>