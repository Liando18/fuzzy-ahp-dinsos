<?php

$no = 1;
$msg_text = isset($_SESSION['msg_text']) ? $_SESSION['msg_text'] : '';
$msg_type = isset($_SESSION['msg_type']) ? $_SESSION['msg_type'] : '';

$queryPengguna = $crud->read(
    "pengguna",
    "ORDER BY id_pengguna DESC"
);

if (isset($_POST['tambah'])) {
    # code...
    $queryCekPengguna = $crud->read(
        "pengguna",
        "WHERE username = '$_POST[username]'"
    );

    if (mysqli_num_rows($queryCekPengguna) > 0) {
        # code...
        $_SESSION['msg_text'] = "Username yang anda masukan sudah digunakan";
        $_SESSION['msg_type'] = "warning";
    } else {
        # code...
        try {
            # code...
            $crud->create(
                "pengguna",
                "username, password, nama_pengguna, role",
                "'$_POST[username]', '$_POST[password]', '$_POST[nama_pengguna]', '$_POST[role]'"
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
    $queryCekPengguna = $crud->read(
        "pengguna",
        "WHERE username = '$_POST[username]'"
    );

    if (mysqli_num_rows($queryCekPengguna) > 1) {
        # code...
        $_SESSION['msg_text'] = "Username yang anda masukan sudah digunakan";
        $_SESSION['msg_type'] = "warning";
    } else {
        # code...
        try {
            # code...
            $crud->update(
                "pengguna",
                "username='$_POST[username]', password='$_POST[password]', nama_pengguna='$_POST[nama_pengguna]', role='$_POST[role]'",
                "id_pengguna = '$_POST[id_pengguna]'"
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
            "pengguna",
            "id_pengguna",
            $_POST['id_pengguna']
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
