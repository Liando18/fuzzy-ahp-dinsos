<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Head -->
    <?php include 'app/view/layout/head.php' ?>
    <!-- \Head -->
</head>

<body>

    <!-- Controller -->
    <?php include 'app/controller/dashboard/data_nilai.php' ?>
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
                                <div class="card-header">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahModal">
                                        Tambah Data
                                    </button>

                                    <!-- <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                                        Import Excel
                                    </button> -->

                                    <!-- Form Tambah Data -->
                                    <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <form method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Form Tambah Data</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-12 mb-3">
                                                                <label class="form-label">NIK | Nama</label>
                                                                <select id="tom-select" placeholder="Cari Data" autocomplete="off" name="id_masyarakat" class="form-control" required>
                                                                    <option value="">Pilih</option>
                                                                    <?php foreach ($queryMasyarakat as $rows) : ?>
                                                                        <?php $queryCekNilai = $crud->read("penilaian", "WHERE id_masyarakat = '$rows[id_masyarakat]'") ?>
                                                                        <?php if (mysqli_num_rows($queryCekNilai) > 0) : ?>
                                                                            <option value="" disabled><?= $rows['id_masyarakat'] ?> | <?= $rows['nama_masyarakat'] ?></option>
                                                                        <?php else : ?>
                                                                            <option value="<?= $rows['id_masyarakat'] ?>"><?= $rows['nik_masyarakat'] ?> | <?= $rows['nama_masyarakat'] ?></option>
                                                                        <?php endif ?>
                                                                    <?php endforeach ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">Periode</label>
                                                                <select class="form-control" name="periode" required>
                                                                    <option value="">Pilih</option>
                                                                    <option value="1">I</option>
                                                                    <option value="2">II</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">Tahun</label>
                                                                <select class="form-control" name="tahun" required>
                                                                    <option value="">Pilih</option>
                                                                    <?php for ($i = 2020; $i <= date('Y'); $i++) :  ?>
                                                                        <option value="<?= $i ?>"><?= $i ?></option>
                                                                    <?php endfor ?>
                                                                </select>
                                                            </div>
                                                            <?php foreach ($queryKriteria as $kriteria) : ?>
                                                                <?php $kode = $kriteria['kode_kriteria'] ?>
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label"><?= $kriteria['nama_kriteria'] ?> (<?= $kode ?>)</label>
                                                                    <select name="<?= $kode ?>" class="form-control" required>
                                                                        <option value="" disabled selected>Pilih Indikator</option>
                                                                        <?php $queryIndikator = $crud->read("indikator", "WHERE id_kriteria = '$kriteria[id_kriteria]'") ?>
                                                                        <?php foreach ($queryIndikator as $indikator) : ?>
                                                                            <option value="<?= $indikator['id_indikator'] ?>">
                                                                                <?= $indikator['nama_indikator'] ?> (Skala Indikator : <?= $indikator['skala_indikator'] ?>)
                                                                            </option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                </div>
                                                            <?php endforeach ?>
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
                                    <!-- \Form Tambah Data -->

                                    <!-- Form Import Data -->
                                    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Form Tambah Data</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Upload Excel (Format: .xlsx)</label>
                                                                <input type="file" class="form-control" name="filexlsx" accept=".xlsx" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" name="import" class="btn btn-success">Upload</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- \Form Import Data -->

                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover text-center align-middle">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Periode</th>
                                                    <th>NIK</th>
                                                    <th>Nama</th>
                                                    <?php foreach ($queryKriteria as $col) : ?>
                                                        <th><?= $col['nama_kriteria'] ?></th>
                                                    <?php endforeach; ?>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($queryNilai)) : ?>
                                                    <?php $no = 1; ?>
                                                    <?php foreach ($queryNilai as $id_masyarakat => $data) : ?>
                                                        <tr>
                                                            <td><?= $no++ ?></td>
                                                            <td><?= $data['tahun'] ?>/<?= $data['periode'] == 1 ? 'I' : 'II' ?></td>
                                                            <td><?= $data['nik'] ?? '-' ?></td>
                                                            <td><?= $data['nama'] ?? '-' ?></td>
                                                            <?php foreach ($queryKriteria as $col) : ?>
                                                                <td><?= $data['penilaian'][$col['nama_kriteria']] ?? '-' ?></td>
                                                            <?php endforeach; ?>
                                                            <td>
                                                                <!-- Button Edit -->
                                                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $no ?>">
                                                                    Edit
                                                                </button>
                                                                <!-- Button Hapus -->
                                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapusModal<?= $no ?>">
                                                                    Hapus
                                                                </button>
                                                            </td>
                                                        </tr>

                                                        <!-- Modal Edit -->
                                                        <div class="modal fade" id="editModal<?= $no ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog modal-lg">
                                                                <form method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Form Edit Data</h1>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <input type="hidden" name="id_masyarakat" value="<?= $id_masyarakat ?>">
                                                                            <div class="row">
                                                                                <div class="col-md-12 mb-3">
                                                                                    <label class="form-label">NIK | Nama Masyarakat</label>
                                                                                    <input type="text" class="form-control"
                                                                                        value="<?= $data['nik'] ?> | <?= $data['nama'] ?>" readonly>
                                                                                </div>
                                                                                <div class="col-md-6 mb-3">
                                                                                    <label class="form-label">Periode</label>
                                                                                    <input type="text" name="periode" class="form-control"
                                                                                        value="<?= $data['periode'] ?>" readonly>
                                                                                </div>
                                                                                <div class="col-md-6 mb-3">
                                                                                    <label class="form-label">Tahun</label>
                                                                                    <input type="text" name="tahun" class="form-control"
                                                                                        value="<?= $data['tahun'] ?>" readonly>
                                                                                </div>
                                                                                <?php foreach ($queryKriteria as $kriteria) : ?>
                                                                                    <div class="col-md-6 mb-3">
                                                                                        <label class="form-label"><?= $kriteria['nama_kriteria'] ?></label>
                                                                                        <select name="<?= $kriteria['kode_kriteria'] ?>" class="form-control" required>
                                                                                            <option value="" disabled selected>Pilih</option>
                                                                                            <?php
                                                                                            $queryIndikator = $crud->read("indikator", "WHERE id_kriteria = '$kriteria[id_kriteria]'");
                                                                                            foreach ($queryIndikator as $indikator) : ?>
                                                                                                <option value="<?= $indikator['id_indikator'] ?>"
                                                                                                    <?= isset($data['penilaian'][$kriteria['id_kriteria']]) &&
                                                                                                        $data['penilaian'][$kriteria['id_kriteria']] == $indikator['skala_indikator']
                                                                                                        ? 'selected' : '' ?>>
                                                                                                    <?= $indikator['nama_indikator'] ?>
                                                                                                    (Skala: <?= $indikator['skala_indikator'] ?>)
                                                                                                </option>
                                                                                            <?php endforeach; ?>
                                                                                        </select>
                                                                                    </div>
                                                                                <?php endforeach; ?>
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

                                                        <!-- Modal Hapus -->
                                                        <div class="modal fade" id="hapusModal<?= $no ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <form method="post" class="needs-validation" novalidate enctype="multipart/form-data">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Form Hapus Data</h1>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <input type="hidden" name="id_masyarakat" value="<?= $id_masyarakat ?>">
                                                                            <p>Yakin ingin hapus data dengan nama <b><?= $data['nama'] ?></b> ?</p>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                            <button type="submit" name="hapus" class="btn btn-danger">Hapus</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>

                                                    <?php endforeach; ?>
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