<?php

$no = 1;
$total_bobot = 0;

$queryKriteria = $crud->read(
    "kriteria",
    "ORDER BY kode_kriteria ASC"
);

$msg_text = isset($_SESSION['msg_text']) ? $_SESSION['msg_text'] : '';
$msg_type = isset($_SESSION['msg_type']) ? $_SESSION['msg_type'] : '';

if (isset($_POST['tambah'])) {
    # code...
    try {
        # code...

        $queryCekKriteria = $crud->read(
            "kriteria",
            "WHERE kode_kriteria = '$_POST[kode_kriteria]' OR nama_kriteria = '$_POST[nama_kriteria]'"
        );

        if (mysqli_num_rows($queryCekKriteria) > 0) {
            # code...
            $_SESSION['msg_text'] = "Kode Kriteria atau Nama Kriteria Tidak Boleh Sama";
            $_SESSION['msg_type'] = "warning";
        } else {
            $crud->create(
                "kriteria",
                "kode_kriteria, nama_kriteria, jenis_kriteria",
                "'$_POST[kode_kriteria]', '$_POST[nama_kriteria]', '$_POST[jenis_kriteria]'"
            );

            $_SESSION['msg_text'] = "Data Berhasil Disimpan";
            $_SESSION['msg_type'] = "success";
        }
    } catch (Exception $err) {
        # code...
        $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page);
}

if (isset($_POST['edit'])) {
    # code...
    try {
        # code...
        $crud->update(
            "kriteria",
            "nama_kriteria='$_POST[nama_kriteria]', jenis_kriteria='$_POST[jenis_kriteria]'",
            "kode_kriteria = '$_POST[kode_kriteria]'"
        );

        $_SESSION['msg_text'] = "Data Berhasil Disimpan";
        $_SESSION['msg_type'] = "success";
    } catch (Exception $err) {
        # code...
        $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page);
}

if (isset($_POST['hapus'])) {
    # code...
    try {
        # code...
        $crud->delete(
            "kriteria",
            "kode_kriteria",
            $_POST['kode_kriteria']
        );

        $_SESSION['msg_text'] = "Data Berhasil Disimpan";
        $_SESSION['msg_type'] = "success";
    } catch (Exception $err) {
        # code...
        $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page);
}
