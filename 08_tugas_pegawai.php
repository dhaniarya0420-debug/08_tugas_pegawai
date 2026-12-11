
<?php

// CLASS INDUK
class Pegawai {
    private $nip;
    private $nama;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

   final public function getNip() {
    return $this->nip;
    }

    public function hitungGaji() {
        return 0;
    }
}

// CLASS PEGAWAI TETAP
class PegawaiTetap extends Pegawai {

    public function hitungGaji() {
        return 6000000;
    }
}

// CLASS PEGAWAI KONTRAK
class PegawaiKontrak extends Pegawai {

    public function hitungGaji() {
        return 4000000;
    }
}

// FINAL CLASS LAPORAN
final class LaporanPegawai {

    public function tampilkan(Pegawai $pegawai) {

        if ($pegawai instanceof PegawaiTetap) {
            $jenis = "Tetap";
        } else {
            $jenis = "Kontrak";
        }

        echo "<tr>";
        echo "<td>" . $pegawai->getNip() . "</td>";
        echo "<td>" . $pegawai->getNama() . "</td>";
        echo "<td>" . $jenis . "</td>";
        echo "<td>Rp " .
        number_format($pegawai->hitungGaji(), 0, ',', '.') .
        "</td>";
        echo "</tr>";
    }
}

// MEMBUAT ARRAY DATA PEGAWAI
$data = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];

// MEMBUAT LAPORAN
$laporan = new LaporanPegawai();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pegawai</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 850px;
            margin: auto;
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:nth-child(even) {
            background: #eff6ff;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>DATA PEGAWAI</h2>

    <table>
        <tr>
            <th>NIP</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Gaji</th>
        </tr>

        <?php
        foreach ($data as $pegawai) {
            $laporan->tampilkan($pegawai);
        }
        ?>

    </table>

</div>

</body>
</html>
