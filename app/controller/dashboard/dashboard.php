<?php

$msg_text = isset($_SESSION['msg_text']) ? $_SESSION['msg_text'] : '';
$msg_type = isset($_SESSION['msg_type']) ? $_SESSION['msg_type'] : '';

$queryPengguna = $crud->read(
    "pengguna",
    "ORDER BY role ASC"
);

$queryMasyarakat = $crud->read(
    "masyarakat",
    "ORDER BY nik_masyarakat ASC"
);

$dataPenilaian = $crud->readPenilaian();
$queryPenilaian = $dataPenilaian['penilaian'];
