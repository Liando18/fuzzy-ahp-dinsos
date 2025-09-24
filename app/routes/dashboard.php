<?php

if (isset($_SESSION[$data_akses]) == true) {
    # code...
    $roleAuth = $_SESSION['role'];
    $idPenggunaAuth = $_SESSION['id_pengguna'];

    $dataPengguna = mysqli_fetch_array(
        $crud->read(
            "pengguna",
            "WHERE id_pengguna = '$idPenggunaAuth'"
        )
    );

    if ($page == "Dashboard") {
        # code...
        $dataPage = [
            "panel" => "Home",
            "page" => "Dashboard",
            "icon" => "ri-home-6-line"
        ];

        include 'app/view/page/dashboard/dashboard.php';
    } elseif ($page == "Logout") {
        # code...
        session_destroy();
        echo $fungsi->Redirect('?a=Login');
    } elseif ($page == "DataPengguna") {
        # code...
        $dataPage = [
            "panel" => "Data",
            "page" => "Data Pengguna",
            "icon" => "ri-user-settings-line"
        ];

        include 'app/view/page/dashboard/data_pengguna.php';
    } elseif ($page == "DataMasyarakat") {
        # code...
        $dataPage = [
            "panel" => "Data",
            "page" => "Data Masyarakat",
            "icon" => "ri-user-line"
        ];

        include 'app/view/page/dashboard/data_masyarakat.php';
    } elseif ($page == "Penilaian") {
        # code...
        $dataPage = [
            "panel" => "Penilaian",
            "page" => "Data Penilaian",
            "icon" => "ri-draft-line"
        ];

        include 'app/view/page/dashboard/data_nilai.php';
    } elseif ($page == "Kriteria") {
        # code...
        $dataPage = [
            "panel" => "SPK",
            "page" => "Kriteria",
            "icon" => "ri-settings-2-line"
        ];

        include 'app/view/page/dashboard/spk_kriteria.php';
    } elseif ($page == "UpdateKriteria") {
        # code...
        $dataPage = [
            "panel" => "SPK",
            "page" => "Update Kriteria",
            "icon" => "ri-settings-2-line"
        ];

        include 'app/view/page/dashboard/spk_kriteria_bobot.php';
    } elseif ($page == "Indikator") {
        # code...
        $dataPage = [
            "panel" => "SPK",
            "page" => "Indikator",
            "icon" => "ri-settings-2-line"
        ];

        include 'app/view/page/dashboard/spk_indikator.php';
    } elseif ($page == "UpdateIndikator") {
        # code...
        $dataPage = [
            "panel" => "SPK",
            "page" => "Update Indikator",
            "icon" => "ri-settings-2-line"
        ];

        include 'app/view/page/dashboard/spk_indikator_bobot.php';
    } elseif ($page == "FAHP") {
        # code...
        $dataPage = [
            "panel" => "SPK",
            "page" => "Perhtiungan SPK",
            "icon" => "ri-settings-2-line"
        ];

        include 'app/view/page/dashboard/spk_fahp.php';
    } elseif ($page == "WP") {
        # code...
        $dataPage = [
            "panel" => "SPK",
            "page" => "Perhitungan Metode Weighted Product (WP)",
            "icon" => "ri-settings-2-line"
        ];

        include 'app/view/page/dashboard/spk_wp.php';
    } elseif ($page == "Laporan") {
        # code...
        $dataPage = [
            "panel" => "Laporan",
            "page" => "Laporan Penerima Bantuan Sosial Menggunakan Metode Fuzzy AHP",
            "icon" => "ri-file-text-line"
        ];

        include 'app/view/page/dashboard/laporan.php';
    } else {
        # code...
        echo $fungsi->Redirect('?p=Dashboard');
    }
} else {
    # code...
    echo $fungsi->Redirect('?a=Login');
}
