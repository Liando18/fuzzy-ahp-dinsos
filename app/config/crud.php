<?php

class CRUD extends DB
{
    public function create($table, $col, $value)
    {
        return mysqli_query(
            $this->con,
            "INSERT INTO $table ($col) VALUES ($value)"
        );
    }

    public function read($table, $opsi = "", $key = "*")
    {
        return mysqli_query(
            $this->con,
            "SELECT $key FROM $table $opsi"
        );
    }

    public function update($table, $value, $where)
    {
        return mysqli_query(
            $this->con,
            "UPDATE $table SET $value WHERE $where"
        );
    }

    public function delete($table, $key, $value)
    {
        return mysqli_query(
            $this->con,
            "DELETE FROM $table WHERE $key = '$value'"
        );
    }

    public function readCostume($sql)
    {
        # code...
        return mysqli_query(
            $this->con,
            "$sql"
        );
    }

    public function readPenilaian(int $periode = 0, int $tahun = 0)
    {
        $queryKriteria = mysqli_query(
            $this->con,
            "SELECT * FROM kriteria"
        );

        $kriteria = [];
        while ($row = mysqli_fetch_assoc($queryKriteria)) {
            $kriteria[$row['id_kriteria']] = [
                'kode' => $row['kode_kriteria'],
                'nama' => $row['nama_kriteria'],
                'jenis' => $row['jenis_kriteria'],
                'bobot' => $row['bobot_kriteria']
            ];
        }

        if ($periode == 0 and $tahun == 0) {
            $queryPenilaian = mysqli_query(
                $this->con,
                "SELECT penilaian.periode, penilaian.tahun, masyarakat.id_masyarakat, masyarakat.nik_masyarakat, masyarakat.nama_masyarakat, kriteria.id_kriteria, kriteria.nama_kriteria, indikator.nama_indikator, indikator.skala_indikator FROM penilaian
                    JOIN masyarakat ON penilaian.id_masyarakat = masyarakat.id_masyarakat
                    JOIN kriteria ON penilaian.id_kriteria = kriteria.id_kriteria
                    JOIN indikator ON penilaian.id_indikator = indikator.id_indikator
                    ORDER BY masyarakat.id_masyarakat, kriteria.id_kriteria"
            );
        } else {
            $queryPenilaian = mysqli_query(
                $this->con,
                "SELECT penilaian.periode, penilaian.tahun, masyarakat.id_masyarakat, masyarakat.nik_masyarakat, masyarakat.nama_masyarakat, kriteria.id_kriteria, kriteria.kode_kriteria, kriteria.nama_kriteria, indikator.nama_indikator, indikator.skala_indikator FROM penilaian
                    JOIN masyarakat ON penilaian.id_masyarakat = masyarakat.id_masyarakat
                    JOIN kriteria ON penilaian.id_kriteria = kriteria.id_kriteria
                    JOIN indikator ON penilaian.id_indikator = indikator.id_indikator
                    WHERE penilaian.periode = '$periode' AND penilaian.tahun = '$tahun'
                    ORDER BY masyarakat.id_masyarakat, kriteria.id_kriteria"
            );
        }

        $penilaian = [];
        while ($row = mysqli_fetch_assoc($queryPenilaian)) {
            $penilaian[$row['id_masyarakat']]['nik'] = $row['nik_masyarakat'];
            $penilaian[$row['id_masyarakat']]['nama'] = $row['nama_masyarakat'];
            $penilaian[$row['id_masyarakat']]['periode'] = $row['periode'];
            $penilaian[$row['id_masyarakat']]['tahun'] = $row['tahun'];
            $penilaian[$row['id_masyarakat']]['penilaian'][$row['nama_kriteria']] = $row['nama_indikator'];
            $penilaian[$row['id_masyarakat']]['penilaian'][$row['id_kriteria']] = $row['skala_indikator'];
        }

        return [
            'kriteria' => $kriteria,
            'penilaian' => $penilaian,
        ];
    }
}
