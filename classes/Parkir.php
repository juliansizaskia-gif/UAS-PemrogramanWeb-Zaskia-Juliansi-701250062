<?php

class Parkir
{
    private $koneksi;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }

    // Function 1: Menambahkan kendaraan
    public function tambahKendaraan($no_polisi, $jenis)
    {
        $no_polisi = strtoupper(trim($no_polisi));

        if (empty($no_polisi)) {
            return "Nomor polisi wajib diisi!";
        }

        if (!in_array($jenis, [
            "Mobil Pribadi",
            "Pickup",
            "Minibus"
        ])) {
            return "Jenis kendaraan tidak valid!";
        }

        $cek = $this->koneksi->prepare(
            "SELECT id FROM parkir
             WHERE no_polisi = ? AND status = 'Masuk'"
        );

        $cek->execute([$no_polisi]);

        if ($cek->rowCount() > 0) {
            return "Kendaraan masih berada di area parkir!";
        }

        $sql = "INSERT INTO parkir
                (no_polisi, jenis, waktu_masuk, status)
                VALUES (?, ?, NOW(), 'Masuk')";

        $stmt = $this->koneksi->prepare($sql);
        $stmt->execute([$no_polisi, $jenis]);

        return "Kendaraan berhasil ditambahkan!";
    }

    // Function 2: Menghitung biaya
    public function hitungBiaya($jenis, $jam)
    {
        switch ($jenis) {
            case "Mobil Pribadi":
                $tarifAwal = 3000;
                break;

            case "Pickup":
                $tarifAwal = 5000;
                break;

            case "Minibus":
                $tarifAwal = 7000;
                break;

            default:
                return 0;
        }

        if ($jam <= 1) {
            return $tarifAwal;
        } else {
            return $tarifAwal + (($jam - 1) * 2000);
        }
    }

    // Function 3: Memproses kendaraan keluar
    public function kendaraanKeluar($id)
    {
        $stmt = $this->koneksi->prepare(
            "SELECT * FROM parkir WHERE id = ?"
        );

        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data || $data['status'] != 'Masuk') {
            return "Data parkir tidak valid!";
        }

        $selisih = time() - strtotime($data['waktu_masuk']);

        $jam = max(1, ceil($selisih / 3600));

        $biaya = $this->hitungBiaya(
            $data['jenis'],
            $jam
        );

        $update = $this->koneksi->prepare(
            "UPDATE parkir
             SET waktu_keluar = NOW(),
                 biaya = ?,
                 status = 'Keluar'
             WHERE id = ?"
        );

        $update->execute([$biaya, $id]);

        return "Kendaraan berhasil keluar. Biaya: Rp" .
               number_format($biaya, 0, ',', '.');
    }

    // Function 4: Menampilkan data
    public function semuaData()
    {
        $sql = "SELECT * FROM parkir ORDER BY id DESC";

        return $this->koneksi
                    ->query($sql)
                    ->fetchAll(PDO::FETCH_ASSOC);
    }

    // Function 5: Menghitung kendaraan aktif
    public function jumlahAktif()
    {
        $sql = "SELECT COUNT(*) FROM parkir
                WHERE status = 'Masuk'";

        return $this->koneksi->query($sql)->fetchColumn();
    }

    // Function 6: Menghitung pendapatan
    public function totalPendapatan()
    {
        $sql = "SELECT SUM(biaya) FROM parkir
                WHERE status = 'Keluar'";

        return $this->koneksi->query($sql)->fetchColumn() ?? 0;
    }
}