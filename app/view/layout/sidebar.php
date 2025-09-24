<nav id="sidebar" class="sidebar-wrapper">
    <!-- Sidebar menu starts -->
    <div class="sidebarMenuScroll mt-1">
        <ul class="sidebar-menu">
            <li class="<?= $page == "Dashboard" ? 'current-page' : '' ?>">
                <a href="?p=Dashboard">
                    <i class="ri-home-6-line"></i>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
            <?php if ($roleAuth == "2") : ?>
                <li class="<?= $page == "DataPengguna" ? 'current-page' : '' ?>">
                    <a href="?p=DataPengguna">
                        <i class="ri-user-settings-line"></i>
                        <span class="menu-text">Data Pengguna</span>
                    </a>
                </li>
                <li class="<?= $page == "DataMasyarakat" ? 'current-page' : '' ?>">
                    <a href="?p=DataMasyarakat">
                        <i class="ri-user-line"></i>
                        <span class="menu-text">Data Masyarakat</span>
                    </a>
                </li>
                <li class="<?= $page == "Penilaian" ? 'current-page' : '' ?>">
                    <a href="?p=Penilaian">
                        <i class="ri-draft-line"></i>
                        <span class="menu-text">Data Penilaian</span>
                    </a>
                </li>
                <li class="treeview <?= ($page == "Kriteria" or $page == "FAHP") ? 'current-page' : '' ?>">
                    <a href="#!">
                        <i class="ri-settings-2-line"></i>
                        <span class="menu-text">SPK</span>
                    </a>
                    <ul class="treeview-menu">
                        <li>
                            <a href="?p=Kriteria">Kriteria</a>
                        </li>
                        <!-- <li>
                            <a href="?p=Kriteria">Indikator</a>
                        </li> -->
                        <li>
                            <a href="?p=FAHP">Perhitungan</a>
                        </li>
                    </ul>
                </li>
            <?php endif ?>
            <li class="<?= $page == "Laporan" ? 'current-page' : '' ?>">
                <a href="?p=Laporan">
                    <i class="ri-file-text-line"></i>
                    <span class="menu-text">Laporan Penilaian</span>
                </a>
            </li>
        </ul>
    </div>
    <!-- Sidebar menu ends -->
</nav>