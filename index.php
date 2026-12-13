<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mahasiswa Baru FTD Kampus ITB (institut teknik bandung)</title>
    <link rel="stylesheet" href="src/style.css">
</head>
<body>
<h2>Pendaftaran Mahasiswa Baru FTD</h2>
<?php
// ARRAY
$prodi = [
    "S1 Sistem Informasi" => 7500000,
    "S1 DKV"              => 7000000,
    "S1 Informatika"      => 8000000
];

// FUNGSI
function hitungDP($total) {
    return $total * 0.3;            // DP 30%
}

function hitungCicilan($sisa, $tenor) {
    return $sisa / $tenor;
}

// PROSEDUR
function tampilkanMenu($prodi) {
    echo "<h3>Daftar Program Studi</h3>";
    // PERULANGAN
    foreach ($prodi as $nama => $spp) {
        echo $nama . " - Rp " . number_format($spp, 0, ",", ".") . "<br>";
    }
}
?>
<?php tampilkanMenu($prodi); ?>
<h3>Form Pendaftaran</h3>
<form method="post">
    Nama : <input type="text" name="nama"><br><br>

    Program Studi :
    <select name="prodi">
        <?php foreach ($prodi as $nama => $spp) { ?>
            <option value="<?= $nama ?>"><?= $nama ?></option>
        <?php } ?>
    </select><br><br>

    Pembayaran :
    <input type="radio" name="metode" value="langsung" checked onclick="tampilCicilan(false)"> Langsung
    <input type="radio" name="metode" value="cicilan" onclick="tampilCicilan(true)"> Cicilan<br><br>

    <div id="boxCicilan" hidden>
        Jumlah cicilan :
        <select name="tenor">
            <option value="3">3 kali</option>
            <option value="6">6 kali</option>
            <option value="8">8 kali</option>
        </select><br><br>
    </div>

    <script>
        function tampilCicilan(tampil) {
            document.getElementById("boxCicilan").hidden = !tampil;
        }
    </script>

    <input type="submit" name="daftar" value="Daftar">
</form>

<?php
// SEQUENCE
if (isset($_POST['daftar'])) {
    $nama   = $_POST['nama'];
    $pilih  = $_POST['prodi'];
    $metode = $_POST['metode'];
    $tenor  = $_POST['tenor'];

    $total = $prodi[$pilih];       

    echo "<hr>";
    echo "<h3>Hasil Pendaftaran</h3>";
    echo "Nama Mahasiswa : $nama <br>";
    echo "Program Studi  : $pilih <br>";
    echo "Total SPP      : Rp " . number_format($total, 0, ",", ".") . "<br>";

    // PERCABANGAN if - else
    if ($metode == "langsung") {
        echo "Pembayaran langsung, SPP lunas.";
    } else {
        $dp    = hitungDP($total);             
        $sisa  = $total - $dp;
        $cicil = hitungCicilan($sisa, $tenor);  

        echo "Uang Muka (30%) : Rp " . number_format($dp, 0, ",", ".") . "<br>";
        echo "Sisa dicicil    : Rp " . number_format($sisa, 0, ",", ".") . "<br><br>";

        // PERULANGAN for
        for ($i = 1; $i <= $tenor; $i++) {
            echo "Cicilan ke-$i : Rp " . number_format($cicil, 0, ",", ".") . "<br>";
        }
    }
}
?>
</body>
</html>