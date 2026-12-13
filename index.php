<?php
require_once "config/koneksi.php";
require_once "classes/Parkir.php";

$parkir = new Parkir($koneksi);
$pesan = "";

// Memproses input dan kendaraan keluar
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["aksi"]) && $_POST["aksi"] == "masuk") {

        $pesan = $parkir->tambahKendaraan(
            $_POST["no_polisi"] ?? "",
            $_POST["jenis"] ?? ""
        );

    } elseif (isset($_POST["aksi"]) && $_POST["aksi"] == "keluar") {

        $pesan = $parkir->kendaraanKeluar(
            $_POST["id"] ?? 0
        );
    }
}

$dataParkir = $parkir->semuaData();
$jumlahAktif = $parkir->jumlahAktif();
$pendapatan = $parkir->totalPendapatan();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Pengelolaan Parkir Mobil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <span class="navbar-brand">
            PARKIR MOBIL
        </span>
    </div>
</nav>

<div class="container">

    <h3 class="mb-4">Dashboard Parkir Mobil</h3>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <!-- Dashboard -->
    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="card p-4">
                <h5>Kendaraan Sedang Parkir</h5>
                <h2><?= $jumlahAktif ?> Mobil</h2>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card p-4">
                <h5>Total Pendapatan</h5>
                <h2>
                    Rp<?= number_format($pendapatan, 0, ',', '.') ?>
                </h2>
            </div>
        </div>

    </div>

    <!-- Form Kendaraan Masuk -->
    <div class="card p-4 mb-4">

        <h4 class="mb-3">Input Kendaraan Masuk</h4>

        <form method="POST">

            <input type="hidden" name="aksi" value="masuk">

            <div class="mb-3">
                <label class="form-label">Nomor Polisi</label>

                <input type="text"
                       name="no_polisi"
                       class="form-control"
                       placeholder="Contoh: BH 1234 AB"
                       maxlength="20"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kendaraan</label>

                <select name="jenis" class="form-select" required>
                    <option value="">Pilih jenis kendaraan</option>
                    <option value="Mobil Pribadi">Mobil Pribadi</option>
                    <option value="Pickup">Pickup</option>
                    <option value="Minibus">Minibus</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Tambah Kendaraan
            </button>

        </form>

    </div>

    <!-- Tabel Data Parkir -->
    <div class="card p-4 mb-5">

        <h4 class="mb-3">Data Parkir Kendaraan</h4>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Polisi</th>
                        <th>Jenis</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($dataParkir) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($dataParkir as $data): ?>

                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($data["no_polisi"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data["jenis"]) ?>
                        </td>

                        <td><?= $data["waktu_masuk"] ?></td>

                        <td>
                            <?= $data["waktu_keluar"] ?? "-" ?>
                        </td>

                        <td>
                            Rp<?= number_format($data["biaya"], 0, ',', '.') ?>
                        </td>

                        <td>
                            <?php if ($data["status"] == "Masuk"): ?>
                                <span class="badge bg-success">Masuk</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Keluar</span>
                            <?php endif; ?>
                        </td>

                        <td>

                            <?php if ($data["status"] == "Masuk"): ?>

                            <form method="POST"
                                  onsubmit="return confirm('Proses kendaraan keluar?')">

                                <input type="hidden" name="aksi" value="keluar">

                                <input type="hidden"
                                       name="id"
                                       value="<?= $data["id"] ?>">

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Kendaraan Keluar
                                </button>

                            </form>

                            <?php else: ?>

                                <span class="text-muted">Selesai</span>

                            <?php endif; ?>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada data kendaraan.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>