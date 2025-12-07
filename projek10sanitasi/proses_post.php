

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Data Mahasiswa</title>

    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(#135deg, #3586f0ff, #73b2faff, #629ae4ff);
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
        .item {
            margin-bottom: 12px;
            font-size: 15px;
            color: #265c8fff;
        }
        .item b {
            color: #1f4c77;
        }
        .btn {
            display: block;
            margin-top: 25px;
            padding: 12px;
            width: 100%;
            text-align: center;
            background: #63a7d4ff;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.25s;
        }
        .btn:hover {
            background: #4895b9ff;
            transform: translateY(-2px);
        }
    </style>

</head>
<body>
<?php
$nim = $_POST['nim'] ?? '';
$nama = $_POST['nama'] ?? '';
$umur = $_POST['umur'] ?? '';
$tempat_lahir = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
$no_hp = $_POST['no_hp'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$kota = $_POST['kota'] ?? '';
$jk = $_POST['jk'] ?? '';
$status = $_POST['status'] ?? '';
$hobi = $_POST['hobi'] ?? '';
$hobi_output = implode(",",$hobi);
$email = $_POST['email'] ?? '';
?>
<div class="container">

    <h2>Data yang Dikirim</h2>

    <div class="item"><b>NIM:</b> <?= $nim ?></div>
    <div class="item"><b>Nama:</b> <?= $nama ?></div>
    <div class="item"><b>Umur:</b> <?= $umur ?></div>
    <div class="item"><b>Tempat Lahir:</b> <?= $tempat_lahir ?></div>
    <div class="item"><b>Tanggal Lahir:</b> <?= $tanggal_lahir ?></div>
    <div class="item"><b>No HP:</b> <?= $no_hp ?></div>
    <div class="item"><b>Alamat:</b> <?= $alamat ?></div>
    <div class="item"><b>Kota:</b> <?= $kota ?></div>
    <div class="item"><b>Jenis Kelamin:</b> <?= $jk ?></div>
    <div class="item"><b>Status Kawin:</b> <?= $status ?></div>
    <div class="item"><b>Hobi:</b> <?= $hobi_output ?></div>
    <div class="item"><b>Email:</b> <?= $email ?></div>

    <a href="F_POST.php" class="btn">Kembali ke Form</a>

</div>

</body>
</html>


?>
</body>
</html>