<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }

        .card-header {
            background-color: #007bff;
            color: white;
        }

        .form-label {
            font-weight: bold;
        }

        .result-box {
            margin-top: 20px;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container mt-4 mb-5 px-5">
        <div class="card shadow-sm">
            <div class="card-header text-center bg-primary text-white">
                <h1 class="h4 mb-0">Form Penilaian Mahasiswa</h1>
            </div>
            
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Masukkan Nama</label>
                        <input type="text" class="form-control" name="nama" placeholder="Agus" 
                               value="<?= $_POST['nama'] ?? '' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Masukkan NIM</label>
                        <input type="text" class="form-control" name="nim" placeholder="202332xxx" 
                               value="<?= $_POST['nim'] ?? '' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai Kehadiran (10%)</label>
                        <input type="number" class="form-control" name="kehadiran" placeholder="0 - 100" min="0" max="100" 
                               value="<?= $_POST['kehadiran'] ?? '' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai Tugas (20%)</label>
                        <input type="number" class="form-control" name="tugas" placeholder="0 - 100" min="0" max="100" 
                               value="<?= $_POST['tugas'] ?? '' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai UTS (30%)</label>
                        <input type="number" class="form-control" name="uts" placeholder="0 - 100" min="0" max="100" 
                               value="<?= $_POST['uts'] ?? '' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai UAS (40%)</label>
                        <input type="number" class="form-control" name="uas" placeholder="0 - 100" min="0" max="100" 
                               value="<?= $_POST['uas'] ?? '' ?>">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="proses" class="btn btn-primary">Proses</button>
                    </div>
                </form>

                <?php
                
                if (isset($_POST['proses'])) {
                    
                    // 1. Ambil Data
                    $nama = trim($_POST['nama']);
                    $nim  = trim($_POST['nim']);
                    $kehadiran = $_POST['kehadiran'];
                    $tugas = $_POST['tugas'];
                    $uts   = $_POST['uts'];
                    $uas   = $_POST['uas'];

                    // 2. Validasi Input Kosong
                    // Jika ada satu saja yang kosong, tampilkan pesan error merah
                    if (empty($nama) || empty($nim) || $kehadiran === "" || $tugas === "" || $uts === "" || $uas === "") {
                        echo "<div class='alert alert-danger mt-3 text-center font-weight-bold'>Semua kolom harus diisi!</div>";
                    } 
                    else {
                        // 3. Proses Hitung (Jika data lengkap)
                        $val_absen = floatval($kehadiran);
                        $val_tugas = floatval($tugas);
                        $val_uts   = floatval($uts);
                        $val_uas   = floatval($uas);

                        // Hitung Rumus
                        $nilai_akhir = ($val_absen * 0.1) + ($val_tugas * 0.2) + ($val_uts * 0.3) + ($val_uas * 0.4);

                        // Tentukan Grade
                        if ($nilai_akhir >= 85) $grade = "A";
                        elseif ($nilai_akhir >= 70) $grade = "B";
                        elseif ($nilai_akhir >= 55) $grade = "C";
                        elseif ($nilai_akhir >= 40) $grade = "D";
                        else $grade = "E";

                        // Tentukan Kelulusan
                        $lulus = true;
                        if ($nilai_akhir < 60) $lulus = false; // Syarat Nilai Akhir
                        if ($val_absen <= 70) $lulus = false;  // Syarat Absen
                        if ($val_tugas < 40 || $val_uts < 40 || $val_uas < 40) $lulus = false; // Syarat Komponen

                        $status_text = $lulus ? "LULUS" : "TIDAK LULUS";
                        $bg_class = $lulus ? "bg-success" : "bg-danger";

                        // 4. Tampilkan Hasil (Langsung di-echo di sini)
                        ?>
                        
                        <div class="card mt-4 border shadow-none">
                            <div class="card-header text-white text-center <?php echo $bg_class; ?>">
                                <h5 class="mb-0">Hasil Penilaian</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center mb-3">
                                    <div class="col-md-6"><h5>Nama: <?php echo htmlspecialchars($nama); ?></h5></div>
                                    <div class="col-md-6"><h5>NIM: <?php echo htmlspecialchars($nim); ?></h5></div>
                                </div>
                                <hr>
                                <div class="px-3">
                                    <p class="mb-1">Nilai Kehadiran: <?php echo $val_absen; ?>%</p>
                                    <p class="mb-1">Nilai Tugas: <?php echo $val_tugas; ?></p>
                                    <p class="mb-1">Nilai UTS: <?php echo $val_uts; ?></p>
                                    <p class="mb-1">Nilai UAS: <?php echo $val_uas; ?></p>
                                    <hr>
                                    <p class="mb-1 fw-bold">Nilai Akhir: <?php echo number_format($nilai_akhir, 2); ?></p>
                                    <p class="mb-1 fw-bold">Grade: <?php echo $grade; ?></p>
                                    <h5 class="mt-3 fw-bold">Status: <span class="<?php echo $lulus ? 'text-success' : 'text-danger'; ?>"><?php echo $status_text; ?></span></h5>
                                </div>
                                
                                <div class="d-grid gap-2 mt-4">
                                    <a href="trial.php" class="btn <?php echo $bg_class; ?>">Selesai</a>
                                </div>
                            </div>
                        </div>

                        <?php
                    }
                }
                ?>
                
            </div>
        </div>
    </div>
</body>
</html>