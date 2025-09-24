<?php

$no = 1;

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

$periode = isset($_POST['periode']) ? $_POST['periode'] : 0;
$tahun = isset($_POST['tahun']) ? $_POST['tahun'] : 0;
$jumlah = isset($_POST['jumlah']) ? $_POST['jumlah'] : 0;

if (isset($_POST['cek'])) {
    $dataPenilaian = $crud->readPenilaian($periode, $tahun);
    $queryNilai = $dataPenilaian['penilaian'];

    $bobotKriteria = [];
    foreach ($queryKriteria as $col) {
        $bobotKriteria[$col['id_kriteria']] = $col['bobot_kriteria'];
    }

    $hasilGlobal = [];
    foreach ($queryNilai as $id_masyarakat => $data) {
        $total = 0;
        foreach ($queryKriteria as $col) {
            $idKriteria = $col['id_kriteria'];
            $nilai = $data['penilaian'][$idKriteria] ?? 0;
            $total += $nilai * $bobotKriteria[$idKriteria];
        }
        $hasilGlobal[$id_masyarakat] = [
            'nik'   => $data['nik'],
            'nama'  => $data['nama'],
            'total' => round($total, 5)
        ];
    }

    $hasilRanking = $hasilGlobal;
    usort($hasilRanking, function ($a, $b) {
        return $b['total'] <=> $a['total'];
    });

    $rank = 1;
    foreach ($hasilRanking as &$row) {
        $row['rank'] = $rank++;
    }

    unset($row);
}
