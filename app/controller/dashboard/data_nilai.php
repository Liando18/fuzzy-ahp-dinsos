<?php

use Shuchkin\SimpleXLSX;

$no = 1;

$dataPenilaian = $crud->readPenilaian();
$queryNilai = $dataPenilaian['penilaian'];

$queryKriteria = $crud->read(
    "kriteria",
    "ORDER BY kode_kriteria ASC"
);

$queryMasyarakat = $crud->read(
    "masyarakat",
    "ORDER BY nik_masyarakat ASC"
);

$msg_text = isset($_SESSION['msg_text']) ? $_SESSION['msg_text'] : '';
$msg_type = isset($_SESSION['msg_type']) ? $_SESSION['msg_type'] : '';

if (isset($_POST['import'])) {
    $file = $_FILES['filexlsx']['tmp_name'];

    if ($xlsx = SimpleXLSX::parse($file)) {
        $rows = $xlsx->rows();

        $headers = $rows[0];

        try {
            foreach ($rows as $index => $row) {
                if ($index == 0) continue;

                $nbpt    = $crud->con->real_escape_string($row[2] ?? '');
                $periode = $crud->con->real_escape_string($row[0] ?? '');
                $tahun   = $crud->con->real_escape_string($row[1] ?? '');


                $cekSiswa = $crud->read("siswa", "WHERE nbpt = '$nbpt'");
                if (mysqli_num_rows($cekSiswa) < 1) {
                    continue;
                }

                $i = 3; // Mulai dari kolom ke-4 (C1, C2, ...)
                foreach ($queryKriteria as $kriteria) {
                    $kodeKriteria = $kriteria['kode_kriteria'];
                    $skalaNilai = $row[$i] ?? null;

                    if ($skalaNilai === null || $skalaNilai === '') {
                        $i++;
                        continue;
                    }

                    $getIndikator = $crud->read("indikator", "WHERE kode_kriteria = '$kodeKriteria' AND skala_indikator = '$skalaNilai' LIMIT 1");
                    if (mysqli_num_rows($getIndikator) < 1) {
                        $i++;
                        continue;
                    }

                    $indikator = mysqli_fetch_assoc($getIndikator);
                    $idIndikator = $indikator['id_indikator'];

                    $cekNilai = $crud->read("penilaian", "WHERE nbpt = '$nbpt' AND periode = '$periode' AND tahun = '$tahun' AND kode_kriteria = '$kodeKriteria'");
                    if (mysqli_num_rows($cekNilai) > 0) {
                        $i++;
                        continue;
                    }

                    $crud->create(
                        "penilaian",
                        "nbpt, periode, tahun, kode_kriteria, id_indikator",
                        "'$nbpt', '$periode', '$tahun', '$kodeKriteria', '$idIndikator'"
                    );

                    $i++;
                }
            }

            $_SESSION['msg_text'] = "Import penilaian berhasil!";
            $_SESSION['msg_type'] = "success";
        } catch (Exception $e) {
            $_SESSION['msg_text'] = "Kesalahan: " . $e->getMessage();
            $_SESSION['msg_type'] = "danger";
        }
    } else {
        $_SESSION['msg_text'] = "Gagal membaca file Excel: " . SimpleXLSX::parseError();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=$page");
}


if (isset($_POST['tambah'])) {
    try {
        foreach ($queryKriteria as $kriteria) {
            $idKriteria = $kriteria['id_kriteria'];
            $idIndikator = $_POST[$kriteria['kode_kriteria']];

            $crud->create(
                "penilaian",
                "id_masyarakat, periode, tahun, id_kriteria, id_indikator",
                "'$_POST[id_masyarakat]', '$_POST[periode]', '$_POST[tahun]', '$idKriteria', '$idIndikator'"
            );
        }

        $_SESSION['msg_text'] = "Data berhasil disimpan";
        $_SESSION['msg_type'] = "success";
    } catch (Exception $err) {
        $_SESSION['msg_text'] = "Kesalahan: " . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page);
}

if (isset($_POST['edit'])) {
    try {
        foreach ($queryKriteria as $kriteria) {
            $idKriteria = $kriteria['id_kriteria'];
            $idIndikator = $_POST[$kriteria['kode_kriteria']];

            $crud->update(
                "penilaian",
                "id_indikator = '$idIndikator'",
                "id_masyarakat = '$_POST[id_masyarakat]' 
                 AND id_kriteria = '$idKriteria' 
                 AND periode = '$_POST[periode]' 
                 AND tahun = '$_POST[tahun]'"
            );
        }

        $_SESSION['msg_text'] = "Data berhasil diubah";
        $_SESSION['msg_type'] = "success";
    } catch (Exception $err) {
        $_SESSION['msg_text'] = "Kesalahan: " . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page);
}

if (isset($_POST['hapus'])) {
    try {
        $crud->delete(
            "penilaian",
            "id_masyarakat = '$_POST[id_masyarakat]' 
             AND periode = '$_POST[periode]' 
             AND tahun = '$_POST[tahun]'"
        );

        $_SESSION['msg_text'] = "Data berhasil dihapus";
        $_SESSION['msg_type'] = "success";
    } catch (Exception $err) {
        $_SESSION['msg_text'] = "Kesalahan: " . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page);
}
