<?php
$masaSession = 60 * 60 * 24 * 30;
ini_set('session.gc_maxlifetime', $masaSession);
session_set_cookie_params($masaSession);
session_start();
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [];
}
function hitungTotal($s)
{
    return $s['mtk'] + $s['bhs'] + $s['ipa'];
}
function hitungRata($s)
{
    return hitungTotal($s) / 3;
}
function cekKeterangan($rata)
{
    if ($rata >= 70) {
        return 'Lulus';
    }
    return 'Tidak Lulus';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $mtk = $_POST['mtk'];
    $bhs = $_POST['bhs'];
    $ipa = $_POST['ipa'];
    if ($nama !== '' && is_numeric($mtk) && is_numeric($bhs) && is_numeric($ipa)) {
        $_SESSION['siswa'][] = ['nama' => $nama, 'mtk' => (int) $mtk, 'bhs' => (int) $bhs, 'ipa' => (int) $ipa];
    }
    header('Location: index.php');
    exit;
}
$siswa = $_SESSION['siswa'];
$modeDetail = isset($_GET['detail']) && isset($siswa[(int) $_GET['detail']]);
$semuaRata = [];
foreach ($siswa as $s) {
    $semuaRata[] = hitungRata($s);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Pengolahan Nilai Ujian</title>
    <style>

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 0;
        }

        .kop {
            text-align: center;
            padding: 15px 0 8px;
            border-bottom: 4px double #000;
        }

        .kop h2 {
            margin: 3px 0;
            font-size: 14px;
        }

        .form {
            width: 240px;
            margin: 15px auto;
        }

        .form label {
            display: block;
            margin-top: 8px;
            font-size: 11px;
        }

        .form input {
            width: 100%;
            padding: 4px;
            box-sizing: border-box;
        }

        .form button {
            margin-top: 10px;
            padding: 5px 10px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }

        .isi {
            padding: 10px 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table.kecil {
            width: auto;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 5px 8px;
            text-align: left;
        }

        th {
            background: #f3f3f3;
        }

        .hijau {
            color: green;
        }

        .merah {
            color: red;
        }

        .ringkas {
            margin-top: 10px;
        }
    </style>
</head>
<body>

<?php if ($modeDetail) : ?>

    <?php $d = $siswa[(int) $_GET['detail']]; ?>
    <?php $rata = hitungRata($d); ?>
    <?php $ket = cekKeterangan($rata); ?>

    <div class="isi">
        <h3>Detail Nilai Siswa</h3>
        <table class="kecil">
            <tr>
                <th>Nama</th>
                <th>Matematika</th>
                <th>Bahasa</th>
                <th>IPA</th>
                <th>Total</th>
                <th>Rata-rata</th>
                <th>Keterangan</th>
            </tr>
            <tr>
                <td><?= htmlspecialchars($d['nama']) ?></td>
                <td><?= $d['mtk'] ?></td>
                <td><?= $d['bhs'] ?></td>
                <td><?= $d['ipa'] ?></td>
                <td><?= hitungTotal($d) ?></td>
                <td><?= number_format($rata, 2) ?></td>
                <td class="<?= $ket === 'Lulus' ? 'hijau' : 'merah' ?>"><?= $ket ?></td>
            </tr>
        </table>
        <p><a href="index.php">&laquo; Kembali</a></p>
    </div>

<?php else : ?>

    <div class="kop">
        <img src="logo.jpg" alt="Logo" width="45">
        <h2>Aplikasi Pengolahan Nilai Ujian</h2>
        <h2>SMK Negeri 1 Tengaran</h2>
        <small>Jl. Darul'naim Desa Karangduren Kec. Tengaran Kab. Semarang</small>
    </div>

    <form method="post" action="index.php" class="form">
        <label>Nama Siswa:</label>
        <input type="text" name="nama" required>
        <label>Nilai Matematika:</label>
        <input type="number" name="mtk" min="0" max="100" required>
        <label>Nilai Bahasa:</label>
        <input type="number" name="bhs" min="0" max="100" required>
        <label>Nilai IPA:</label>
        <input type="number" name="ipa" min="0" max="100" required>
        <button type="submit">Tambah Data</button>
    </form>

    <?php if (count($siswa) > 0) : ?>
    <div class="isi">
        <h3>Daftar Nilai Siswa</h3>
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Matematika</th>
                <th>Bahasa</th>
                <th>IPA</th>
                <th>Rata-rata</th>
                <th>Keterangan</th>
                <th>Detail</th>
            </tr>
            <?php foreach ($siswa as $i => $s) : ?>
                <?php $rata = hitungRata($s); ?>
                <?php $ket = cekKeterangan($rata); ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($s['nama']) ?></td>
                    <td><?= $s['mtk'] ?></td>
                    <td><?= $s['bhs'] ?></td>
                    <td><?= $s['ipa'] ?></td>
                    <td><?= number_format($rata, 2) ?></td>
                    <td class="<?= $ket === 'Lulus' ? 'hijau' : 'merah' ?>"><?= $ket ?></td>
                    <td><a href="index.php?detail=<?= $i ?>">Detail</a></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <p class="ringkas">
            Rata-rata tertinggi: <b><?= number_format(max($semuaRata), 2) ?></b> |
            Rata-rata terendah: <b><?= number_format(min($semuaRata), 2) ?></b>
        </p>
    </div>
    <?php endif; ?>

<?php endif; ?>

</body>
</html>