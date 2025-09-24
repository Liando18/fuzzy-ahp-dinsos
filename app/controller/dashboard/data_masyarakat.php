<?php

use Shuchkin\SimpleXLSX;

$no = 1;
$queryMasyarakat = $crud->read(
    "masyarakat",
    "ORDER BY nik_masyarakat ASC"
);

$msg_text = isset($_SESSION['msg_text']) ? $_SESSION['msg_text'] : '';
$msg_type = isset($_SESSION['msg_type']) ? $_SESSION['msg_type'] : '';

if (isset($_POST['import'])) {
    $xlsx = $_FILES['xlsx']['tmp_name'];

    if ($simpleXLSX = SimpleXLSX::parse($xlsx)) {
        try {
            foreach ($simpleXLSX->rows() as $index => $item) {
                if ($index == 0) continue;

                $nbpt    = $crud->con->real_escape_string($item[0] ?? '');
                $nama    = $crud->con->real_escape_string($item[1] ?? '');
                $kelas   = $crud->con->real_escape_string($item[2] ?? '');
                $jurusan = $crud->con->real_escape_string($item[3] ?? '');

                if (empty($nbpt) || empty($nama)) continue;

                $crud->create(
                    "siswa",
                    "nbpt, nama_siswa, kelas_siswa, jurusan_siswa",
                    "'$nbpt', '$nama', '$kelas', '$jurusan'"
                );
            }

            $_SESSION['msg_text'] = "Data Berhasil Disimpan";
            $_SESSION['msg_type'] = "success";
        } catch (Exception $err) {
            $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
            $_SESSION['msg_type'] = "danger";
        }
    } else {
        $_SESSION['msg_text'] = "Gagal membaca file: " . SimpleXLSX::parseError();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page);
}

if (isset($_POST['tambah'])) {
    # code...
    $queryCek = $crud->read(
        "masyarakat",
        "WHERE nik_masyarakat = '$_POST[nik_masyarakat]'"
    );

    if (mysqli_num_rows($queryCek) > 0) {
        # code...
        $_SESSION['msg_text'] = "NIK yang anda masukan sudah digunakan";
        $_SESSION['msg_type'] = "warning";
    } else {
        # code...
        try {
            # code...
            $crud->create(
                "masyarakat",
                "nik_masyarakat, nama_masyarakat",
                "'$_POST[nik_masyarakat]', '$_POST[nama_masyarakat]'"
            );

            $_SESSION['msg_text'] = "Data Berhasil Disimpan";
            $_SESSION['msg_type'] = "success";
        } catch (Exception $err) {
            # code...
            $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
            $_SESSION['msg_type'] = "danger";
        }
    }

    echo $fungsi->Redirect("?p=" . $page);
}

if (isset($_POST['edit'])) {
    # code...
    $queryCek = $crud->read(
        "masyarakat",
        "WHERE nik_masyarakat = '$_POST[nik_masyarakat]'"
    );

    if (mysqli_num_rows($queryCek) > 1) {
        # code...
        $_SESSION['msg_text'] = "NIK yang anda masukan sudah digunakan";
        $_SESSION['msg_type'] = "warning";
    } else {
        # code...
        try {
            # code...
            $crud->update(
                "masyarakat",
                "nik_masyarakat='$_POST[nik_masyarakat]', nama_masyarakat='$_POST[nama_masyarakat]'",
                "nik_masyarakat = '$_POST[nik_masyarakat]'"
            );

            $_SESSION['msg_text'] = "Data Berhasil Diubah";
            $_SESSION['msg_type'] = "success";
        } catch (Exception $err) {
            # code...
            $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
            $_SESSION['msg_type'] = "danger";
        }
    }

    echo $fungsi->Redirect("?p=" . $page);
}

if (isset($_POST['hapus'])) {
    # code...
    try {
        # code...
        $crud->delete(
            "masyarakat",
            "nik_masyarakat",
            $_POST['nik_masyarakat']
        );

        $_SESSION['msg_text'] = "Data Berhasil Dihapus";
        $_SESSION['msg_type'] = "success";
    } catch (Exception $err) {
        # code...
        $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page);
}
