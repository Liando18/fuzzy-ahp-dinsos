<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Head -->
    <?php include 'app/view/layout/head.php' ?>
    <!-- \Head -->
</head>

<body>
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
    <!-- Controller -->
    <?php include 'app/controller/dashboard/spk_indikator_bobot.php' ?>
    <!-- \Controller -->

    <!-- Loading -->
    <?php include 'app/view/layout/loading.php' ?>
    <!-- Loading -->

    <!-- App -->
    <div class="page-wrapper">
        <!-- Navbar -->
        <?php include 'app/view/layout/navbar.php' ?>
        <!-- \Navbar -->

        <!-- Main -->
        <div class="main-container">
            <!-- Sidebar -->
            <?php include 'app/view/layout/sidebar.php' ?>
            <!-- \Sidebar -->

            <!-- Content -->
            <div class="app-container">
                <!--  Header -->
                <div class="app-hero-header d-flex align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <i class="<?= $dataPage['icon'] ?> lh-1 pe-3 me-3 border-end"></i>
                            <a href="?p=<?= $page ?>"><?= $dataPage['panel'] ?></a>
                        </li>
                        <li class="breadcrumb-item text-primary" aria-current="page">
                            <?= $dataPage['page'] ?>
                        </li>
                    </ol>
                </div>
                <!-- \Header -->

                <!-- Body -->
                <div class="app-body">
                    <div class="row gx-3 mb-3">
                        <div class="col-12">
                            <h2 class="fw-bolder">
                                <?= $dataPage['page'] ?> <?= $get_kode ?>
                            </h2>
                        </div>
                    </div>
                    <?php if (!empty($msg_text) or !empty($msg_type)) : ?>
                        <div class="row gx-3">
                            <div class="col-12">
                                <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show" role="alert">
                                    <strong><?= $msg_text ?></strong>
                                    <?php unset($_SESSION['msg_text']) ?>
                                    <?php unset($_SESSION['msg_type']) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                    <div class="row gx-3">
                        <div class="col-12">
                            <div class="card mb-3 shadow">
                                <div class="card-header">

                                    <a href="?p=Indikator&Kode=<?= $get_kode ?>" class="btn btn-secondary">
                                        Kembali
                                    </a>

                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card mb-3 shadow">
                                <div class="card-body">
                                    <h4 class="mb-3">Keterangan</h4>
                                    <table class="table table-hover table-bordered text-center align-middle">
                                        <thead class="table-secondary">
                                            <tr>
                                                <th>No</th>
                                                <th>Skala TFN</th>
                                                <th>Invers Skala TFN</th>
                                                <th>Defenisi Variabel Linguistik</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>(1, 1, 1)</td>
                                                <td>(1, 1, 1)</td>
                                                <td>Perbandingan elemen yang sama</td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>(1, 3/2, 2)</td>
                                                <td>(1/2, 2/3, 1)</td>
                                                <td>Elemen satu cukup penting dari yang lainnya</td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>(2, 5/2, 3)</td>
                                                <td>(1/3, 2/5, 1/2)</td>
                                                <td>Elemen lebih penting dari yang lainnya</td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td>(3, 7/2, 4)</td>
                                                <td>(1/4, 2/7, 1/3)</td>
                                                <td>Elemen sangat lebih penting dari yang lain</td>
                                            </tr>
                                            <tr>
                                                <td>5</td>
                                                <td>(4, 9/2, 9/2)</td>
                                                <td>(2/9, 2/9, 1/4)</td>
                                                <td>Elemen mutlak lebih penting dari yang lainnya</td>
                                            </tr>
                                            <tr></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card mb-3 shadow">
                                <div class="card-body">
                                    <h4 class="mb-3">Input</h4>
                                    <form method="post">
                                        <table class="table table-bordered text-center align-middle" id="fuzzyTable">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th rowspan="2" class="align-middle">KODE</th>
                                                    <?php foreach ($indikatorList as $kode): ?>
                                                        <th colspan="3"><?= $kode['kode'] ?></th>
                                                    <?php endforeach; ?>
                                                </tr>
                                                <tr>
                                                    <?php foreach ($indikatorList as $kode): ?>
                                                        <th>L</th>
                                                        <th>M</th>
                                                        <th>U</th>
                                                    <?php endforeach; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($indikatorList as $i => $kodeBaris): ?>
                                                    <tr>
                                                        <th><?= $kodeBaris['kode'] ?></th>
                                                        <?php foreach ($indikatorList as $j => $kodeKolom): ?>
                                                            <?php if ($i === $j): ?>
                                                                <td>1</td>
                                                                <td>1</td>
                                                                <td>1</td>
                                                            <?php elseif ($i > $j): ?>
                                                                <td colspan="3">
                                                                    <select
                                                                        name="cell_<?= $i ?>_<?= $j ?>"
                                                                        class="form-select form-select-sm fuzzy-select text-center"
                                                                        data-row="<?= $i ?>"
                                                                        data-col="<?= $j ?>"
                                                                        required>
                                                                        <option value="">-- Pilih --</option>
                                                                        <optgroup label="Skala TFN">
                                                                            <?php foreach ($skalaTFN as $key => $skala): ?>
                                                                                <option value='<?= json_encode(["type" => "tfn", "val" => $skala["val"], "inv" => $skala["inv"]]) ?>'
                                                                                    <?php if (!empty($_POST["cell_{$i}_{$j}"]) && $_POST["cell_{$i}_{$j}"] === json_encode(["type" => "tfn", "val" => $skala["val"], "inv" => $skala["inv"]])) echo "selected"; ?>>
                                                                                    <?= $skala['val'] ?>
                                                                                </option>
                                                                            <?php endforeach; ?>
                                                                        </optgroup>
                                                                        <optgroup label="Invers Skala TFN">
                                                                            <?php foreach ($skalaTFN as $key => $skala): ?>
                                                                                <option value='<?= json_encode(["type" => "inv", "val" => $skala["inv"], "inv" => $skala["val"]]) ?>'
                                                                                    <?php if (!empty($_POST["cell_{$i}_{$j}"]) && $_POST["cell_{$i}_{$j}"] === json_encode(["type" => "inv", "val" => $skala["inv"], "inv" => $skala["val"]])) echo "selected"; ?>>
                                                                                    <?= $skala['inv'] ?>
                                                                                </option>
                                                                            <?php endforeach; ?>
                                                                        </optgroup>
                                                                    </select>
                                                                </td>
                                                            <?php else: ?>
                                                                <td colspan="3" class="inverse-cell" id="cell-<?= $i ?>-<?= $j ?>"></td>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                <?php endforeach; ?>
                                                <tr></tr>
                                            </tbody>
                                        </table>
                                        <button type="submit" class="btn btn-primary" name="proses">Proses</button>
                                        <a href="?p=UpdateIndikator&Kode=<?= $get_kode ?>" class="btn btn-danger ms-2">Reset</a>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php if (isset($_POST['proses'])) : ?>
                            <div class="col-12">
                                <div class="card mb-3 shadow">
                                    <div class="card-body">
                                        <h4 class="mb-3">Matrik Fuzzy</h4>
                                        <?php if (isset($matriksFuzzy)) : ?>
                                            <table class="table table-bordered text-center align-middle">
                                                <thead class="table-secondary">
                                                    <tr>
                                                        <th rowspan="2" class="align-middle">KODE</th>
                                                        <?php foreach ($indikatorList as $kode): ?>
                                                            <th colspan="3"><?= $kode['kode'] ?></th>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                    <tr>
                                                        <?php foreach ($indikatorList as $kode): ?>
                                                            <th>L</th>
                                                            <th>M</th>
                                                            <th>U</th>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($indikatorList as $i => $kodeBaris): ?>
                                                        <tr>
                                                            <th><?= $kodeBaris['kode'] ?></th>
                                                            <?php foreach ($indikatorList as $j => $kodeKolom): ?>
                                                                <?php
                                                                $triple = $matriksFuzzy[$i][$j] ?? [0, 0, 0];
                                                                ?>
                                                                <?php foreach ($triple as $num): ?>
                                                                    <td><?= round($num, 3) ?></td>
                                                                <?php endforeach; ?>
                                                            <?php endforeach; ?>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                    <tr></tr>
                                                </tbody>
                                            </table>
                                        <?php endif ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card mb-3 shadow">
                                    <div class="card-body">
                                        <h4 class="mb-3">Row Sum</h4>
                                        <table class="table table-bordered text-center align-middle">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>L</th>
                                                    <th>M</th>
                                                    <th>U</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($indikatorList as $i => $indikator): ?>
                                                    <tr>
                                                        <th><?= $indikator['kode'] ?></th>
                                                        <td><?= round($rowSum[$i][0], 3) ?></td>
                                                        <td><?= round($rowSum[$i][1], 3) ?></td>
                                                        <td><?= round($rowSum[$i][2], 3) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                <tr class="table-secondary">
                                                    <th>Total</th>
                                                    <td><?= round($totalRow[0], 4) ?></td>
                                                    <td><?= round($totalRow[1], 4) ?></td>
                                                    <td><?= round($totalRow[2], 4) ?></td>
                                                </tr>
                                                <tr></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card mb-3 shadow">
                                    <div class="card-body">
                                        <h4 class="mb-3">Fuzzy Synthetic Extent</h4>
                                        <table class="table table-bordered text-center align-middle">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>L</th>
                                                    <th>M</th>
                                                    <th>U</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($indikatorList as $i => $kode): ?>
                                                    <tr>
                                                        <th><?= $kode['kode'] ?></th>
                                                        <td><?= round($synthetic[$i][0], 5) ?></td>
                                                        <td><?= round($synthetic[$i][1], 5) ?></td>
                                                        <td><?= round($synthetic[$i][2], 5) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                <tr></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card mb-3 shadow">
                                    <div class="card-body">
                                        <h4 class="mb-3">Defuzzifikasi</h4>
                                        <table class="table table-bordered text-center align-middle">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>Defuzzifikasi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($indikatorList as $i => $kode): ?>
                                                    <tr>
                                                        <th><?= $kode['kode'] ?></th>
                                                        <td><?= round($defuzz[$i], 5) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                <tr class="table-secondary">
                                                    <th>Total</th>
                                                    <td><?= round($totalDefuzz, 5) ?></td>
                                                </tr>
                                                <tr></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card mb-3 shadow">
                                    <div class="card-body">
                                        <h4 class="mb-3">Bobot Indikator</h4>
                                        <table class="table table-bordered text-center align-middle">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>Nama</th>
                                                    <th>Bobot</th>
                                                    <th>Presentase</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($indikatorList as $i => $indikator): ?>
                                                    <tr>
                                                        <th><?= $indikator['kode'] ?></th>
                                                        <td><?= $indikator['nama'] ?></td>
                                                        <td><?= round($bobot[$i], 5) ?></td>
                                                        <td><?= round($bobot[$i] * 100, 2) ?>%</td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                <tr></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card mb-3 shadow">
                                    <div class="card-body">
                                        <h4 class="mb-3">Visualisasi Hasil</h4>
                                        <div style="max-width: 600px; margin: auto;">
                                            <canvas id="chartIndikator"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card mb-3 shadow">
                                    <div class="card-body">
                                        <h5 class="mb-3">Simpan Hasil Perhitungan</h5>
                                        <form method="post">
                                            <?php foreach ($indikatorList as $i => $indikator): ?>
                                                <input type="hidden" name="bobot[<?= $i ?>]" value="<?= isset($bobot[$i]) ? $bobot[$i] : 0 ?>">
                                                <input type="hidden" name="kode[<?= $i ?>]" value="<?= $indikator['kode'] ?>">
                                            <?php endforeach; ?>
                                            <button type="submit" class="btn btn-success" name="submit">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
                <!-- \Body -->

                <!-- Footer -->
                <?php include 'app/view/layout/footer.php' ?>
                <!-- \Footer -->
            </div>
            <!-- \Content -->
        </div>
        <!-- \Main -->
    </div>
    <!-- \App -->

    <!-- Script -->
    <?php include 'app/view/layout/script.php' ?>
    <script>
        $(document).on("change", ".fuzzy-select", function() {
            const raw = $(this).val();
            const row = $(this).data("row");
            const col = $(this).data("col");

            if (!raw) {
                $("#cell-" + col + "-" + row).html("");
                return;
            }
            try {
                const data = JSON.parse(raw);

                if (data && data.inv) {
                    const cleaned = data.inv.replace(/\(|\)/g, "");
                    const parts = cleaned.split(",").map(v => v.trim());
                    const html = parts.map(v => "<span class='me-3'>" + v + "</span>").join("");
                    $("#cell-" + col + "-" + row).html(html);
                }
            } catch (e) {
                console.error("Invalid JSON in select value", e);
            }
        });

        $(document).ready(function() {
            $(".fuzzy-select").each(function() {
                if ($(this).val()) {
                    $(this).trigger("change");
                }
            });
        });
    </script>

    <script>
        const ctxIndikator = document.getElementById('chartIndikator').getContext('2d');
        const chartIndikator = new Chart(ctxIndikator, {
            type: 'pie',
            data: {
                labels: <?= json_encode(array_map(fn($i) => $i['nama'] . ' (' . $i['kode'] . ')', $indikatorList)) ?>,
                datasets: [{
                    data: <?= json_encode(array_map(fn($b) => round($b * 100, 2), $bobot)) ?>,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)'
                    ],
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 20,
                            padding: 15
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw + '%';
                            }
                        }
                    },
                    datalabels: {
                        color: '#fff',
                        formatter: (value, context) => value + '%', // hanya tampil persen
                        font: {
                            weight: 'bold',
                            size: 12
                        }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });
    </script>

    <!-- \Script -->
</body>

</html>