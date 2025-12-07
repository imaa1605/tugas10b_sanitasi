<?php

// Fungsi sanitasi
function bersihkan($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Fungsi validasi nama
function validasi_nama($nama) {
    $nama = trim($nama);
    
    if (empty($nama)) {
        return "Nama tidak boleh kosong.";
    }
    
    if (!preg_match("/^[a-zA-Z\s]+$/", $nama)) {
        return "Nama harus hanya berisi huruf dan spasi.";
    }
    
    return "";  
}

// Fungsi validasi umur
function validasi_umur($umur) {
    $umur = trim($umur);
    
    if (empty($umur)) {
        return "Umur tidak boleh kosong.";
    }
    
    if (!is_numeric($umur)) {
        return "Umur harus berupa angka.";
    }
    
    if ($umur < 1 || $umur > 150) {
        return "Umur harus antara 1 dan 150 tahun.";
    }

    return "";  
}

// Fungsi validasi NIM
function validasi_nim($nim) {
    $nim = trim($nim);

    if (empty($nim)) {
        return "NIM tidak boleh kosong.";
    }

    return ""; 
}

$error_nim = "";
$error_nama = "";
$error_umur = "";
$error_form = false;

// Default value agar tidak undefined
$nim = $nama = $umur = $tempat_lahir = $tanggal_lahir = $no_hp = $alamat = $email = "";
$kota = "";
$jk = "";
$status = "";
$hobi_list = [];
$hobi_output = "";

// Validasi jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim           = bersihkan($_POST['nim']);
    $nama          = bersihkan($_POST['nama']);
    $umur          = bersihkan($_POST['umur']);
    $tempat_lahir  = bersihkan($_POST['tempat_lahir']);
    $tanggal_lahir = bersihkan($_POST['tanggal_lahir']);
    $no_hp         = bersihkan($_POST['no_hp']);
    $alamat        = bersihkan($_POST['alamat']);
    $email         = bersihkan($_POST['email']);
    $kota          = bersihkan($_POST['kota']);
    $jk            = isset($_POST['jk']) ? bersihkan($_POST['jk']) : "-";
    $status        = isset($_POST['status']) ? bersihkan($_POST['status']) : "-";
    
    // Validasi nama dan umur
    $error_nama = validasi_nama($nama);
    $error_umur = validasi_umur($umur);
    $error_nim = validasi_nim($nim);
    
    if ($error_nama || $error_umur || $error_nim) {
        $error_form = true;
    }

    // Sanitasi checkbox hobi
    if (!empty($_POST['hobi'])) {
        foreach ($_POST['hobi'] as $h) {
            $hobi_list[] = bersihkan($h);
        }
    }
    $hobi_output = implode(", ", $hobi_list);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Data POST</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #3586f0ff, #73b2faff, #629ae4ff);
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 680px;
        margin: 45px auto;
        background: rgba(255, 255, 255, 0.55);
        padding: 35px;
        border-radius: 20px;
        backdrop-filter: blur(9px);
        box-shadow: 0 0 25px rgba(148, 98, 148, 0.25);
    }
    h2 {
        text-align: center;
        color: #4d89ceff;
        margin-bottom: 25px;
        font-weight: 600;
    }
    label {
        font-weight: 500;
        color: #478fd3ff;
        display: block;
        margin-bottom: 6px;
    }
    input[type="text"],
    input[type="number"],
    input[type="date"],
    input[type="email"],
    textarea,
    select {
        width: 100%;
        padding: 10px;
        border-radius: 10px;
        border: 1.5px solid #8badd4ff;
        box-sizing: border-box;
        margin-bottom: 15px;
        background: #fff8fb;
        font-size: 14px;
        transition: 0.2s;
    }
    input:focus,
    textarea:focus,
    select:focus {
        border-color: #8dbbffff;
        outline: none;
        box-shadow: 0 0 5px #93ccfaff;
    }
    input[type="radio"],
    input[type="checkbox"] {
        margin-right: 6px;
    }
    input[type="submit"] {
        width: 100%;
        background: #63a7d4ff;
        border: none;
        color: white;
        padding: 12px;
        font-size: 16px;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.25s;
        font-weight: 500;
        margin-top: 10px;
    }
    input[type="submit"]:hover {
        background: #4895b9ff;
        transform: translateY(-2px);
    }
    .error-box {
        color: #1098d6ff;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #6ea6faff;
        background: #6ea0fdff;
        margin-bottom: 16px;
        font-size: 14px;
    }
</style>

<script>
function formatNIM(input) {
    let value = input.value.replace(/[^a-zA-Z0-9]/g, "");
    if (value.length > 3 && value.length <= 7) {
        value = value.replace(/(.{3})(.+)/, "$1.$2");
    } 
    else if (value.length > 7) {
        value = value.replace(/(.{3})(.{4})(.+)/, "$1.$2.$3");
    }
    input.value = value;
}
</script>

</head>
<body>

<div class="container">
<h2>Hasil Input Data Mahasiswa – POST</h2>

<?php if ($error_form): ?>
    <div class="error-box">
         <?= $error_nim ?><br>
        <?= $error_nama ?><br>
        <?= $error_umur ?>
    </div>
<?php endif; ?>

<form method="POST">
    <label>NIM</label>
    <input type="text" name="nim" placeholder="[   .   .   ]" oninput="formatNIM(this)" value="<?= $nim ?>">

    <label>Nama</label>
    <input type="text" name="nama" value="<?= $nama ?>">

    <label>Umur</label>
    <input type="text" name="umur" value="<?= $umur ?>">

    <label>Tempat Lahir</label>
    <input type="text" name="tempat_lahir" value="<?= $tempat_lahir ?>">

    <label>Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" value="<?= $tanggal_lahir ?>">

    <label>No HP</label>
    <input type="text" name="no_hp" value="<?= $no_hp ?>">

    <label>Alamat</label>
    <textarea name="alamat"><?= $alamat ?></textarea>

    <label>Email</label>
    <input type="email" name="email" value="<?= $email ?>">

    <label>Kota</label>
    <select name="kota">
        <option value="Semarang" <?= ($kota == "Semarang") ? "selected" : "" ?>>Semarang</option>
        <option value="Solo" <?= ($kota == "Solo") ? "selected" : "" ?>>Solo</option>
        <option value="Brebes" <?= ($kota == "Brebes") ? "selected" : "" ?>>Brebes</option>
        <option value="Kudus" <?= ($kota == "Kudus") ? "selected" : "" ?>>Kudus</option>
        <option value="Demak" <?= ($kota == "Demak") ? "selected" : "" ?>>Demak</option>
        <option value="Salatiga" <?= ($kota == "Salatiga") ? "selected" : "" ?>>Salatiga</option>
    </select>

    <label>Jenis Kelamin</label>
    <input type="radio" name="jk" value="L" <?= ($jk == "L") ? "checked" : "" ?>> Laki-laki
    <input type="radio" name="jk" value="P" <?= ($jk == "P") ? "checked" : "" ?>> Perempuan
    <br><br>

    <label>Status Kawin</label>
    <input type="radio" name="status" value="Belum" <?= ($status == "Belum") ? "checked" : "" ?>> Belum Kawin
    <input type="radio" name="status" value="Kawin" <?= ($status == "Kawin") ? "checked" : "" ?>> Kawin
    <br><br>

    <label>Hobi</label>
    <input type="checkbox" name="hobi[]" value="Membaca" <?= (in_array("Membaca", $hobi_list)) ? "checked" : "" ?>> Membaca
    <input type="checkbox" name="hobi[]" value="Olahraga" <?= (in_array("Olahraga", $hobi_list)) ? "checked" : "" ?>> Olahraga
    <input type="checkbox" name="hobi[]" value="Musik" <?= (in_array("Musik", $hobi_list)) ? "checked" : "" ?>> Musik
    <br><br>

    <input type="submit" value="Kirim">
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error_form) {
    echo "<hr><h3 style='color:#b03a78;'>Data yang diterima:</h3>";
    echo "<p><b>NIM:</b> $nim</p>";
    echo "<p><b>Nama:</b> $nama</p>";
    echo "<p><b>Umur:</b> $umur</p>";
    echo "<p><b>Tempat Lahir:</b> $tempat_lahir</p>";
    echo "<p><b>Tanggal Lahir:</b> $tanggal_lahir</p>";
    echo "<p><b>No HP:</b> $no_hp</p>";
    echo "<p><b>Alamat:</b> $alamat</p>";
    echo "<p><b>Kota:</b> $kota</p>";
    echo "<p><b>Jenis Kelamin:</b> $jk</p>";
    echo "<p><b>Status:</b> $status</p>";
    echo "<p><b>Hobi:</b> $hobi_output</p>";
    echo "<p><b>Email:</b> $email</p>";
}
?>
</div>
</body>
</html>