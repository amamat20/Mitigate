<?php
// ✅ Ambil semua data dari form
$data = [
    "rw" => $_POST['rw'],
    "site_class" => $_POST['site_class'],
    "material_structure" => $_POST['material_structure'],
    "concrete_grade" => $_POST['concrete_grade'],
    "steel_grade" => $_POST['steel_grade'],
    "num_floors" => $_POST['num_floors'],
    "plan_symmetry" => $_POST['plan_symmetry'],
    "has_shear_wall" => $_POST['has_shear_wall'],
    "has_bracing" => $_POST['has_bracing'],
    "foundation_type" => $_POST['foundation_type'],
    "joint_quality" => $_POST['joint_quality'],
    "roof_weight" => $_POST['roof_weight'],
    "expected_design" => $_POST['expected_design'],
];

// Tambahkan drift ratio jika ada
if (!empty($_POST['drift_ratio'])) {
    $data["drift_ratio"] = (float)$_POST['drift_ratio'];
}

// ✅ Kirim data ke Python API
$ch = curl_init('http://python_api:5000/gempa');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$result = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Curl error: ' . curl_error($ch);
    exit;
}

$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpcode !== 200) {
    echo "HTTP error code: $httpcode";
    exit;
}

// ✅ Decode hasil dari Flask
$response = json_decode($result, true);
$final_score = $response['detail']['final_score'] ?? 0;

// ✅ Normalisasi skor untuk peta (0..1)
$normalized_score = ($final_score + 1) / 2;

// ✅ (Opsional) Simpan skor normalized ke file rw_data.json
$rw = $_POST['rw'];
$rw_file = __DIR__ . '/rw_data.json'; // Pastikan path ini benar

$rw_data = file_exists($rw_file) ? json_decode(file_get_contents($rw_file), true) : [];

if (!isset($rw_data[$rw])) {
    $rw_data[$rw] = [
        "scores" => [$normalized_score],
        "count" => 1,
        "average_score" => round($normalized_score, 3)
    ];
} else {
    $rw_data[$rw]["scores"][] = $normalized_score;
    $rw_data[$rw]["count"] = count($rw_data[$rw]["scores"]);
    $rw_data[$rw]["average_score"] = round(array_sum($rw_data[$rw]["scores"]) / $rw_data[$rw]["count"], 3);
}

// Simpan kembali ke rw_data.json
file_put_contents($rw_file, json_encode($rw_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
        name="viewport" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Hasil Analisis Gempa</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>
</head>

<body>
    <div class="wrapper">
        <div class="container">
            <div class="page-inner">
                <div class="page-header">

                    <h2 class="fw-bold mb-3" style="text-align: center;"> 🏠 Hasil Analisis Ketahanan Gempa</h2>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">

                                    <p><strong>Lokasi RW:</strong> <?php echo htmlspecialchars($rw); ?></p>
                                    <p><strong>Hasil:</strong> <?php echo htmlspecialchars($response['hasil'] ?? 'Tidak ada hasil'); ?></p>
                                    <p><strong>Saran:</strong> <?php echo htmlspecialchars($response['saran'] ?? 'Tidak ada saran'); ?></p>

                                    <div class="detail-box">
                                        <h3>📊 Detail Perhitungan</h3>
                                        <ul>
                                            <li>Base Score (mentah): <?php echo htmlspecialchars($response['detail']['base_score']); ?></li>
                                            <li>Penyesuaian Rule: <?php echo htmlspecialchars($response['detail']['adj']); ?></li>
                                            <li>Final Score (mentah): <?php echo htmlspecialchars($final_score); ?></li>
                                            <li>Skor Normalisasi (0..1): <?php echo htmlspecialchars(round($normalized_score, 3)); ?></li>
                                        </ul>
                                    </div>

                                    <p><a href="index.php">← Kembali ke Form</a><a style="float:right;" href="peta.php">Lihat Peta →</a></p>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
            <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
            <script src="../assets/js/core/popper.min.js"></script>
            <script src="../assets/js/core/bootstrap.min.js"></script>

            <!-- jQuery Scrollbar -->
            <script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

            <!-- Chart JS -->
            <script src="../assets/js/plugin/chart.js/chart.min.js"></script>

            <!-- jQuery Sparkline -->
            <script src="../assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

            <!-- Chart Circle -->
            <script src="../assets/js/plugin/chart-circle/circles.min.js"></script>

            <!-- Datatables -->
            <script src="../assets/js/plugin/datatables/datatables.min.js"></script>

            <!-- Bootstrap Notify -->
            <script src="../assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

            <!-- jQuery Vector Maps -->
            <script src="../assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
            <script src="../assets/js/plugin/jsvectormap/world.js"></script>

            <!-- Google Maps Plugin -->
            <script src="../assets/js/plugin/gmaps/gmaps.js"></script>

            <!-- Sweet Alert -->
            <script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>

            <!-- Kaiadmin JS -->
            <script src="../assets/js/kaiadmin.min.js"></script>

            <!-- Kaiadmin DEMO methods, don't include it in your project! -->
            <script src="../assets/js/setting-demo2.js"></script>
</body>

</html>