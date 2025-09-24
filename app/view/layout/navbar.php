<div class="app-header d-flex align-items-center">
    <!-- Toggle buttons starts -->
    <div class="d-flex">
        <button class="toggle-sidebar">
            <i class="ri-menu-line"></i>
        </button>
        <button class="pin-sidebar">
            <i class="ri-menu-line"></i>
        </button>
    </div>
    <!-- Toggle buttons ends -->

    <!-- App brand starts -->
    <div class="app-brand ms-3">
        <a href="/" class="d-lg-block d-none">
            <h4 class="fw-bolder mt-1 text-uppercase text-primary"><?= $dataProject['project'] ?></h4>
        </a>
        <a href="/" class="d-lg-none d-md-block">
            <img src=imgs/logo-sm.svg class="logo" alt="Medicare Admin Template">
        </a>
    </div>
    <!-- App brand ends -->

    <!-- App header actions starts -->
    <div class="header-actions">
        <!-- Header user settings starts -->
        <div class="dropdown ms-2">
            <a id="userSettings" class="dropdown-toggle d-flex align-items-center" href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="avatar-box"><i class="ri-user-2-line"></i></div>
            </a>
            <div class="dropdown-menu dropdown-menu-end shadow-lg">
                <div class="px-3 py-2">
                    <span class="small"><?= $dataPengguna['role'] == "1" ? 'Kepala Dinas' : 'Staff' ?></span>
                    <h6 class="m-0"><?= $dataPengguna['nama_pengguna'] ?></h6>
                </div>
                <div class="mx-3 my-2 d-grid">
                    <a href="?p=Logout" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
        <!-- Header user settings ends -->
    </div>
    <!-- App header actions ends -->
</div>