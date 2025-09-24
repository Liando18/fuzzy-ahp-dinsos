<?php

$no = 1;
$total_bobot = 0;
$kode = $_GET['Kode'];

$dataKriteria = mysqli_fetch_array(
    $crud->read("kriteria", "WHERE kode_kriteria = '$kode'")
);

$idKriteria = $dataKriteria['id_kriteria'];

$queryIndikator = $crud->read(
    "indikator",
    "WHERE id_kriteria = '$idKriteria' ORDER BY kode_indikator ASC"
);

$msg_text = isset($_SESSION['msg_text']) ? $_SESSION['msg_text'] : '';
$msg_type = isset($_SESSION['msg_type']) ? $_SESSION['msg_type'] : '';

if (isset($_POST['tambah'])) {
    try {
        $kodeIndikator = $_POST['kode_indikator'];
        $namaIndikator = $_POST['nama_indikator'];

        $cek = $crud->read(
            "indikator",
            "WHERE kode_indikator = '$kodeIndikator' AND id_kriteria = '$idKriteria'"
        );

        if (mysqli_num_rows($cek) > 0) {
            $_SESSION['msg_text'] = "Kode Indikator sudah dipakai untuk kriteria ini!";
            $_SESSION['msg_type'] = "danger";
        } else {
            $crud->create(
                "indikator",
                "id_kriteria, kode_indikator, nama_indikator",
                "'$idKriteria', '$kodeIndikator', '$namaIndikator'"
            );

            $_SESSION['msg_text'] = "Data Berhasil Disimpan";
            $_SESSION['msg_type'] = "success";
        }
    } catch (Exception $err) {
        $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page . "&Kode=" . $kode);
}


if (isset($_POST['edit'])) {
    try {
        $idIndikator   = $_POST['id_indikator'];
        $kodeIndikator = $_POST['kode_indikator'];
        $namaIndikator = $_POST['nama_indikator'];

        $cek = $crud->read(
            "indikator",
            "WHERE kode_indikator = '$kodeIndikator' 
             AND id_kriteria = '$idKriteria' 
             AND id_indikator != '$idIndikator'"
        );

        if (mysqli_num_rows($cek) > 0) {
            $_SESSION['msg_text'] = "Kode Indikator sudah dipakai untuk kriteria ini!";
            $_SESSION['msg_type'] = "danger";
        } else {
            $crud->update(
                "indikator",
                "kode_indikator='$kodeIndikator', nama_indikator='$namaIndikator'",
                "id_indikator = '$idIndikator'"
            );

            $_SESSION['msg_text'] = "Data Berhasil Diubah";
            $_SESSION['msg_type'] = "success";
        }
    } catch (Exception $err) {
        $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page . "&Kode=" . $kode);
}

if (isset($_POST['hapus'])) {
    try {
        $crud->delete(
            "indikator",
            "id_indikator",
            $_POST['id_indikator']
        );

        $_SESSION['msg_text'] = "Data Berhasil Dihapus";
        $_SESSION['msg_type'] = "success";
    } catch (Exception $err) {
        $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page . "&Kode=" . $kode);
}
