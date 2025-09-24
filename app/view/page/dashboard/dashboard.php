<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Head -->
    <?php include 'app/view/layout/head.php' ?>
    <!-- \Head -->
</head>

<body>

    <!-- Controller -->
    <?php include 'app/controller/dashboard/dashboard.php' ?>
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
                    <div class="row gx-3 mb-4">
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
                        <div class="col-xl-4 col-sm-6 col-12">
                            <div class="card mb-3 shadow">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="p-2 border border-success rounded-circle me-3">
                                            <div class="icon-box md bg-success-subtle rounded-5">
                                                <i class="ri-user-settings-line fs-4 text-success"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h2 class="lh-1"><?= mysqli_num_rows($queryPengguna) ?> Data</h2>
                                            <p class="m-0">Operasional</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6 col-12">
                            <div class="card mb-3 shadow">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="p-2 border border-primary rounded-circle me-3">
                                            <div class="icon-box md bg-primary-subtle rounded-5">
                                                <i class="ri-user-line fs-4 text-primary"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h2 class="lh-1"><?= mysqli_num_rows($queryMasyarakat) ?> Data</h2>
                                            <p class="m-0">Masyarakat</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6 col-12">
                            <div class="card mb-3 shadow">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="p-2 border border-danger rounded-circle me-3">
                                            <div class="icon-box md bg-danger-subtle rounded-5">
                                                <i class="ri-draft-line fs-4 text-danger"></i>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h2 class="lh-1"><?= count($queryPenilaian) ?> Data</h2>
                                            <p class="m-0">Penilaian Siswa</p>
                                        </div>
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