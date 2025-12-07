<!DOCTYPE html>
<html>
<head>
    <title>Form Data (POST)</title>
    <link rel="stylesheet" href="font-family: 'Poppins', sans-serif;

">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #33aafaff, #509aeeff, #42aaf0ff);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 650px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.55);
            padding: 35px;
            border-radius: 20px;
            backdrop-filter: blur(9px);
            box-shadow: 0 0 25px rgba(148, 98, 148, 0.25);
        }

        h2 {
            text-align: center;
            color: #6ea6faff;
            margin-bottom: 25px;
            font-weight: 600;
        }

        label {
            font-weight: 500;
            color: #6ea6faff;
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
            border: 1.5px solid #6ea6faff;
            box-sizing: border-box;
            margin-bottom: 15px;
            background: #fff8fb;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #6ea6faff;
            outline: none;
            box-shadow: 0 0 5px #6ea6faff7;
        }

        .radio-group,
        .checkbox-group {
            margin-bottom: 18px;
        }

        .radio-group input,
        .checkbox-group input {
            margin-right: 6px;
        }

        input[type="submit"] {
            width: 100%;
            background: #6ea6faff;
            border: none;
            color: white;
            padding: 12px;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.25s;
            font-weight: 500;
        }

        input[type="submit"]:hover {
            background: #6ea6faff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Input Data Mahasiswa – POST</h2>

    <form action="proses_post.php" method="POST">

        <label>NIM</label>
        <input type="text" name="nim">

        <label>Nama</label>
        <input type="text" name="nama">

        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir">

        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir">

        <label>Alamat</label>
        <textarea name="alamat" rows="4" cols="30"></textarea>

        <label>No HP</label>
        <input type="text" name="nohp">

        <label>Umur</label>
        <input type="number" name="umur">

        <label>Status</label>
        <div class="radio-group">
            <input type="radio" name="status" value="Kawin"> Kawin
            <input type="radio" name="status" value="Belum Kawin"> Belum Kawin
        </div>

        <label>Hobi</label>
        <div class="checkbox-group">
            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca<br>
            <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga<br>
            <input type="checkbox" name="hobi[]" value="Musik"> Musik<br>
            <input type="checkbox" name="hobi[]" value="Traveling"> Traveling<br>
        </div>

        <label>Kota</label>
        <select name="kota">
            <option>Semarang</option>
            <option>Solo</option>
            <option>Salatiga</option>
            <option>Kudus</option>
            <option>Pekalongan</option>
        </select>

        <label>Jenis Kelamin</label>
        <div class="radio-group">
            <input type="radio" name="jk" value="Laki-laki"> Laki-laki
            <input type="radio" name="jk" value="Perempuan"> Perempuan
        </div>

        <label>Email</label>
        <input type="email" name="email">

        <input type="submit" value="Kirim">
    </form>
</div>

</body>
</html>