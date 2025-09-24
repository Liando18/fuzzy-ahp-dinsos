<?php
$queryKriteria = $crud->read("kriteria", "ORDER BY kode_kriteria ASC");

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

$msg_text = isset($_SESSION['msg_text']) ? $_SESSION['msg_text'] : '';
$msg_type = isset($_SESSION['msg_type']) ? $_SESSION['msg_type'] : '';

$kriteriaList = [];
$kriteriaLabel = [];

if ($queryKriteria) {
    foreach ($queryKriteria as $row) {
        $kriteriaList[] = $row['kode_kriteria'];
        $kriteriaLabel[] = $row['nama_kriteria'] . " (" . $row['kode_kriteria'] . ")";
    }
}


$skalaTFN = [
    "1" => ["val" => "(1,1,1)", "inv" => "(1,1,1)", "text" => "Perbandingan elemen yang sama"],
    "2" => ["val" => "(1,3/2,2)", "inv" => "(1/2,2/3,1)", "text" => "Elemen satu cukup penting dari yang lainnya"],
    "3" => ["val" => "(2,5/2,3)", "inv" => "(1/3,2/5,1/2)", "text" => "Elemen lebih penting dari yang lainnya"],
    "4" => ["val" => "(3,7/2,4)", "inv" => "(1/4,2/7,1/3)", "text" => "Elemen sangat lebih penting dari yang lain"],
    "5" => ["val" => "(4,9/2,9/2)", "inv" => "(2/9,2/9,1/4)", "text" => "Elemen mutlak lebih penting dari yang lainnya"],
];

function parseFraction($value)
{
    if (strpos($value, '/') !== false) {
        list($num, $den) = explode('/', $value);
        return floatval($num) / floatval($den);
    }
    return floatval($value);
}

function parseTriple($triple)
{
    $triple = str_replace(['(', ')', ' '], '', $triple);
    $parts = explode(',', $triple);
    $result = [];
    foreach ($parts as $p) {
        $result[] = parseFraction($p);
    }
    return $result;
}

$bobot = [];

if (isset($_POST['proses'])) {
    $matriksFuzzy = [];

    $missing = [];
    foreach ($kriteriaList as $i => $kodeBaris) {
        foreach ($kriteriaList as $j => $kodeKolom) {
            if ($i > $j) {
                $key = "cell_{$i}_{$j}";
                if (empty($_POST[$key])) {
                    $missing[] = $key;
                }
            }
        }
    }

    if (!empty($missing)) {
        $msg_type = 'danger';
        $msg_text = 'Lengkapi semua pilihan sebelum memproses. Field kosong: ' . implode(', ', $missing);
    } else {
        foreach ($kriteriaList as $i => $kodeBaris) {
            foreach ($kriteriaList as $j => $kodeKolom) {
                if ($i === $j) {
                    $matriksFuzzy[$i][$j] = [1, 1, 1];
                } elseif ($i > $j) {
                    $key = "cell_{$i}_{$j}";
                    $val = json_decode($_POST[$key], true);
                    if ($val && isset($val['val']) && isset($val['inv'])) {
                        $matriksFuzzy[$i][$j] = array_map(fn($x) => round($x, 2), parseTriple($val['val']));
                        $matriksFuzzy[$j][$i] = array_map(fn($x) => round($x, 2), parseTriple($val['inv']));
                    } else {
                        $matriksFuzzy[$i][$j] = [0, 0, 0];
                        $matriksFuzzy[$j][$i] = [0, 0, 0];
                    }
                }
            }
        }

        $rowSum = [];
        $totalRow = [0, 0, 0];
        foreach ($matriksFuzzy as $i => $row) {
            $sumL = $sumM = $sumU = 0;
            foreach ($row as $triple) {
                $sumL += $triple[0];
                $sumM += $triple[1];
                $sumU += $triple[2];
            }

            $rowSum[$i] = [
                round($sumL, 3),
                round($sumM, 3),
                round($sumU, 3),
            ];
            $totalRow[0] += $rowSum[$i][0];
            $totalRow[1] += $rowSum[$i][1];
            $totalRow[2] += $rowSum[$i][2];
        }

        $synthetic = [];
        foreach ($rowSum as $i => $triple) {

            $synthetic[$i] = [
                round($triple[0] / $totalRow[0], 4),
                round($triple[1] / $totalRow[1], 4),
                round($triple[2] / $totalRow[2], 4),
            ];
        }

        $defuzz = [];
        $totalDefuzz = 0;
        foreach ($synthetic as $i => $triple) {
            $d = round(($triple[0] + $triple[1] + $triple[2]) / 3, 5);
            $defuzz[$i] = $d;
            $totalDefuzz += $d;
        }

        foreach ($defuzz as $i => $d) {
            $bobot[$i] = round($d / $totalDefuzz, 5);
        }
    }
}

if (isset($_POST['submit'])) {
    try {
        foreach ($_POST['kode'] as $i => $kode) {
            $updateBobot = $_POST['bobot'][$i];
            $crud->update(
                "kriteria",
                "bobot_kriteria='$updateBobot'",
                "kode_kriteria = '$kode'"
            );
        }

        $_SESSION['msg_text'] = "Data Berhasil Disimpan";
        $_SESSION['msg_type'] = "success";
    } catch (Exception $err) {
        $_SESSION['msg_text'] = "Kesalahan pada :" . $err->getMessage();
        $_SESSION['msg_type'] = "danger";
    }

    echo $fungsi->Redirect("?p=" . $page);
}
