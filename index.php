<?php
session_start();
require_once 'KaryawanCafe.php';

if (!isset($_SESSION['data_gaji'])) {
    $_SESSION['data_gaji'] = [];
}

$error = "";

if (isset($_GET['reset'])) {
    $_SESSION['data_gaji'] = [];
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $posisi = $_POST['posisi'];
    $jamLembur = $_POST['jam_lembur'];

    if ($nama === "" || $posisi === "") {
        $error = "Nama dan posisi wajib diisi!";
    } elseif ($jamLembur < 0) {
        $error = "Jam lembur tidak boleh minus!";
    } else {
        $k = new KaryawanCafe($nama, $posisi, $jamLembur);
        $_SESSION['data_gaji'][] = [
            'nama'   => $k->getNama(),
            'posisi' => $k->getPosisi(),
            'lembur' => $k->uangLembur(),
            'potong' => $k->potongan(),
            'bersih' => $k->gajiBersih()
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penggajian Pegawai Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h3 class="mb-4 text-center">Penggajian Pegawai Kedai Kopi</h3>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5 class="mb-3">Input Gaji</h5>

                <?php if ($error !== ""): ?>
                    <div class="alert alert-danger py-2"><?= $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-2">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Posisi</label>
                        <select name="posisi" class="form-select">
                            <option value="">-- Pilih --</option>
                            <option value="Barista">Barista (3.200.000)</option>
                            <option value="Kasir">Kasir (2.800.000)</option>
                            <option value="Kitchen">Kitchen (3.500.000)</option>
                            <option value="Part-Time">Part-Time (1.800.000)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam Lembur</label>
                        <input type="number" name="jam_lembur" class="form-control" value="0" min="0">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Hitung Gaji</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Daftar Gaji</h5>
                    <?php if (!empty($_SESSION['data_gaji'])): ?>
                        <a href="index.php?reset=1" class="btn btn-sm btn-danger">Reset</a>
                    <?php endif; ?>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Posisi</th>
                            <th>Lembur</th>
                            <th>Potongan</th>
                            <th>Gaji Bersih</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($_SESSION['data_gaji'])): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($_SESSION['data_gaji'] as $row): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['posisi']; ?></td>
                                    <td>Rp <?= number_format($row['lembur'], 0, ',', '.'); ?></td>
                                    <td>Rp <?= number_format($row['potong'], 0, ',', '.'); ?></td>
                                    <td><strong>Rp <?= number_format($row['bersih'], 0, ',', '.'); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>