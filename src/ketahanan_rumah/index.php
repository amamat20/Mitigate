<!DOCTYPE html>
<html lang="id">

<head>
    <meta
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
        name="viewport" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <title>Sistem Pakar Rumah Tahan Gempa</title>
 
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
        <!-- Navbar Start -->
    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0 px-lg-5">
            <a href="/" class="navbar-brand ml-lg-3">
                <h1 class="m-0 text-uppercase text-primary"><i class="fa fa-book-reader mr-3"></i>Mitigate</h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-lg-3" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href='/' class="nav-item nav-link ">Home</a>
                    <a href="/ketahanan_rumah" class="nav-item nav-link active">Analisa</a>
                    <a href="edukasi.php" class="nav-item nav-link">Tentang Rumah</a>
                    
                    <a href="peta.php" class="nav-item nav-link">Lihat Peta</a>
                </div>
                <a href="/ketahanan_rumah/" class="btn btn-primary py-2 px-4 d-none d-lg-block">Coba Analisa</a>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->
        <div class="container">
            
            <div class="page-inner">
                
                <div class="page-header">

                    <h2 class="fw-bold mb-3" style="text-align: center;"> Sistem Pakar Analisis Ketahanan Rumah terhadap Gempa</h2>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 col-lg-6">
                                            <form action="proses.php" method="POST">
                                                <div class="form-group">
                                                    <label for="rw">Lokasi RW Rumah</label>
                                                    <select
                                                        select name="rw" id="rw" required
                                                        class="form-select form-control">
                                                        <option value="">-- Pilih RW --</option>
                                                        <option value="14">RW 14</option>
                                                        <option value="15">RW 15</option>
                                                        <option value="16">RW 16</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="site_class">Klasifikasi Tanah (Site Class)</label>
                                                    <select
                                                        select name="site_class" id="site_class" required
                                                        class="form-select form-control">
                                                        <option value="">-- Pilih --</option>
                                                        <option value="A">A - Sangat keras</option>
                                                        <option value="B">B - Keras</option>
                                                        <option value="C">C - Sedang</option>
                                                        <option value="D">D - Lunak</option>
                                                        <option value="E">E - Sangat lunak</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="material_structure">Material Struktur</label>
                                                    <select
                                                        select name="material_structure" id="material_structure" required
                                                        class="form-select form-control">
                                                        <option value="">-- Pilih --</option>
                                                        <option value="baja">Baja</option>
                                                        <option value="beton">Beton</option>
                                                        <option value="kayu">Kayu</option>
                                                        <option value="batu_bata_ringan">Batu bata / tanpa ring beam</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="concrete_grade">Mutu Beton (f'c)</label>
                                                    <select
                                                        select name="concrete_grade" id="concrete_grade" required
                                                        class="form-select form-control">
                                                        <option value="">-- Pilih --</option>
                                                        <option value="<=20">≤ 20 MPa</option>
                                                        <option value="25">25 MPa</option>
                                                        <option value=">=30">≥ 30 MPa</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="steel_grade">Mutu Baja (fy)</label>
                                                    <select
                                                        select name="steel_grade" id="steel_grade" required
                                                        class="form-select form-control">
                                                        <option value="">-- Pilih --</option>
                                                        <option value="<=300">≤ 300 MPa</option>
                                                        <option value="420">420 MPa</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="num_floors">Jumlah Lantai</label>
                                                    <select
                                                        select name="num_floors" id="num_floors" required
                                                        class="form-select form-control">
                                                        <option value="">-- Pilih --</option>
                                                        <option value="1">1 lantai</option>
                                                        <option value="2">2 lantai</option>
                                                        <option value="3">3 lantai</option>
                                                        <option value=">=4">≥ 4 lantai</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="plan_symmetry">Simetri Denah</label>
                                                    <select
                                                        select name="plan_symmetry" id="plan_symmetry" required
                                                        class="form-select form-control">
                                                        <option value="">-- Pilih --</option>
                                                        <option value="simetris">Simetris</option>
                                                        <option value="asimetris">Asimetris</option>
                                                    </select>
                                                </div>
                                        </div>
                                        <div class="col-md-6 col-lg-6">

                                            <div class="form-group">
                                                <label for="has_shear_wall">Ada Dinding Geser (Shear Wall)?</label>
                                                <select
                                                    select name="has_shear_wall" id="has_shear_wall" required
                                                    class="form-select form-control">
                                                    <option value="">-- Pilih --</option>
                                                    <option value="ya">Ya</option>
                                                    <option value="tidak">Tidak</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="has_bracing">Ada Bracing / Pengaku?</label>
                                                <select
                                                    select name="has_bracing" id="has_bracing" required
                                                    class="form-select form-control">
                                                    <option value="">-- Pilih --</option>
                                                    <option value="ya">Ya</option>
                                                    <option value="tidak">Tidak</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="foundation_type">Jenis Pondasi</label>
                                                <select
                                                    select name="foundation_type" id="foundation_type" required
                                                    class="form-select form-control">
                                                    <option value="">-- Pilih --</option>
                                                    <option value="pondasi_tapak">Pondasi Tapak</option>
                                                    <option value="pondasi_cakar">Pondasi Cakar Ayam</option>
                                                    <option value="pondasi_tiang">Pondasi Tiang</option>
                                                    <option value="pondasi_plat">Pondasi Plat</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="joint_quality">Kualitas Sambungan</label>
                                                <select
                                                    select name="joint_quality" id="joint_quality" required
                                                    class="form-select form-control">
                                                    <option value="">-- Pilih --</option>
                                                    <option value="baik">Baik</option>
                                                    <option value="sedang">Sedang</option>
                                                    <option value="buruk">Buruk</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="roof_weight">Berat Atap</label>
                                                <select
                                                    select name="roof_weight" id="roof_weight" required
                                                    class="form-select form-control">
                                                    <option value="">-- Pilih --</option>
                                                    <option value="ringan">Ringan</option>
                                                    <option value="sedang">Sedang</option>
                                                    <option value="berat">Berat</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="expected_design">Dirancang Sesuai Pedoman?</label>
                                                <select
                                                    select name="expected_design" id="expected_design" required
                                                    class="form-select form-control">
                                                    <option value="">-- Pilih --</option>
                                                    <option value="ya">Ya</option>
                                                    <option value="tidak">Tidak</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="drift_ratio">Drift Ratio (%) [Opsional]</label>
                                                <input
                                                    type="number" step="0.01" min="0" max="1.0" name="drift_ratio" id="drift_ratio"
                                                    class="form-control form-control"
                                                    placeholder="misal: 0.3" />
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="card-action" style="text-align: center;">
                                    <button type="submit" class="btn btn-success" >Analisa Ketahanan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            </form>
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