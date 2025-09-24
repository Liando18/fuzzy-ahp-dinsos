<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Head -->
    <?php include 'app/view/layout/head.php' ?>
    <!-- \Head -->
</head>

<body>

    <!-- Controller -->
    <?php include 'app/controller/dashboard/spk_indikator.php' ?>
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
                                <?= $dataPage['page'] ?> <?= $kode ?>
                            </h2>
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
                                <div class="card-header">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahModal">
                                        Tambah Data
                                    </button>
                                    <a href="?p=UpdateIndikator&Kode=<?= $kode ?>" class="btn btn-warning">UpdateBobot</a>
                                    <a href="?p=Kriteria" class="btn btn-secondary">Kembali</a>

                                    <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Form Tambah Data</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-12 mb-3">
                                                                <label class="form-label">Kode Indikator</label>
                                                                <input type="text" class="form-control" name="kode_indikator" required>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <label class="form-label">Nama Indikator</label>
                                                                <input type="text" class="form-control" name="nama_indikator" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" name="tambah" class="btn btn-success">Tambah Data</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table  table-hover text-center align-middle">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Kode</th>
                                                    <th>Nama</th>
                                                    <th>Bobot</th>
                                                    <th>Presentase</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($queryIndikator as $row) : ?>
                                                    <tr>
                                                        <td><?= $no++ ?></td>
                                                        <td><?= $row['kode_indikator'] ?></td>
                                                        <td><?= $row['nama_indikator'] ?></td>
                                                        <td><?= $row['skala_indikator'] == 0 ? '-' : $row['skala_indikator'] ?></td>
                                                        <td><?= $row['skala_indikator'] == 0 ? '0' : round($row['skala_indikator'], 4) * 100 ?>%</td>
                                                        <td>
                                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $no ?>">
                                                                Edit
                                                            </button>
                                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapusModal<?= $no ?>">
                                                                Hapus
                                                            </button>
                                                        </td>
                                                    </tr>

                                                    <!-- Form Edit Data -->
                                                    <div class="modal fade" id="editModal<?= $no ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <form method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Form Tambah Data</h1>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <input type="hidden" name="id_indikator" required value="<?= $row['id_indikator'] ?>">
                                                                        <div class="row">
                                                                            <div class="col-md-12 mb-3">
                                                                                <label class="form-label">Kode Indikator</label>
                                                                                <input type="text" class="form-control" name="kode_indikator" required value="<?= $row['kode_indikator'] ?>">
                                                                            </div>
                                                                            <div class="col-md-12 mb-3">
                                                                                <label class="form-label">Nama Indikator</label>
                                                                                <input type="text" class="form-control" name="nama_indikator" required value="<?= $row['nama_indikator'] ?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" name="edit" class="btn btn-warning">Edit Data</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    <!-- \Form Edit Data -->

                                                    <!-- Form Hapus Data -->
                                                    <div class="modal fade" id="hapusModal<?= $no ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <form method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Form Edit Data</h1>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <input type="hidden" name="id_indikator" value="<?= $row['id_indikator'] ?>">
                                                                        <p>Yakin ingin hapus data dengan nama <b><?= $row['nama_indikator'] ?></b> ?</p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" name="hapus" class="btn btn-danger">Hapus Data</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    <!-- \Form Hapus Data -->
                                                <?php endforeach ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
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