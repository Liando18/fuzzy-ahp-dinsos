<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Head -->
    <?php include 'app/view/layout/head.php' ?>
    <!-- \Head -->
</head>

<body>

    <!-- Controller -->
    <?php include 'app/controller/dashboard/data_pengguna.php' ?>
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
                    <div class="row gx-3 mb-2">
                        <div class="col-12">
                            <h2 class="fw-bolder">
                                <?= $dataPage['page'] ?>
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

                                    <!-- Form Tambah Data -->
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
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Username</label>
                                                                <input type="text" class="form-control" name="username" required>
                                                            </div>
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Password</label>
                                                                <input type="text" class="form-control" name="password" required>
                                                            </div>
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Nama Pengguna</label>
                                                                <input type="text" class="form-control" name="nama_pengguna" required>
                                                            </div>
                                                            <div class="col-12 mb-3">
                                                                <label class="form-label">Role Akses</label>
                                                                <select name="role" class="form-control" required>
                                                                    <option value="" disabled selected>Pilih Role</option>
                                                                    <option value="1">Kepala Dinas</option>
                                                                    <option value="2">Staff</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- \Form Tambah Data -->
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover text-center align-middle">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Username</th>
                                                    <th>Password</th>
                                                    <th>Nama Pengguna</th>
                                                    <th>Role Pengguna</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($queryPengguna as $row) : ?>
                                                    <tr>
                                                        <td><?= $no++ ?></td>
                                                        <td><?= $row['username'] ?></td>
                                                        <td><?= $row['password'] ?></td>
                                                        <td><?= $row['nama_pengguna'] ?></td>
                                                        <td><?= $row['role'] == "1" ? 'Kepala Dinas' : 'Staff' ?></td>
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
                                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Form Edit Data</h1>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <input type="hidden" name="id_pengguna" value="<?= $row['id_pengguna'] ?>">
                                                                        <div class="row">
                                                                            <div class="col-12 mb-3">
                                                                                <label class="form-label">Username</label>
                                                                                <input type="text" class="form-control" name="username" value="<?= $row['username'] ?>" required>
                                                                            </div>
                                                                            <div class="col-12 mb-3">
                                                                                <label class="form-label">Password</label>
                                                                                <input type="text" class="form-control" name="password" value="<?= $row['password'] ?>" required>
                                                                            </div>
                                                                            <div class="col-12 mb-3">
                                                                                <label class="form-label">Nama Pengguna</label>
                                                                                <input type="text" class="form-control" name="nama_pengguna" value="<?= $row['nama_pengguna'] ?>" required>
                                                                            </div>
                                                                            <div class="col-12 mb-3">
                                                                                <label class="form-label">Role Akses</label>
                                                                                <select name="role" class="form-control" required>
                                                                                    <option value="" disabled selected>Pilih Role</option>
                                                                                    <option value="1" <?= $row['role'] == '1' ? 'selected' : '' ?>>Kepala</option>
                                                                                    <option value="2" <?= $row['role'] == '2' ? 'selected' : '' ?>>Staff</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" name="edit" class="btn btn-warning">Edit</button>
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
                                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Form Hapus Data</h1>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <input type="hidden" name="id_pengguna" value="<?= $row['id_pengguna'] ?>">
                                                                        <p>Yakin ingin hapus data dengan nama <b><?= $row['nama_pengguna'] ?></b> ?</p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" name="hapus" class="btn btn-danger">Hapus</button>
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