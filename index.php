<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Biodata Sederhana (PHP Dasar)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=New+Rocker&family=Tektur:wght@400..900&display=swap" rel="stylesheet">
    <style>
        body {
    font-family: "New Rocker", system-ui;
    font-weight: 400;
    font-style: normal;
            background:url(https://img.freepik.com/premium-photo/3d-illustration-blue-purple-futuristic-sci-fi-techno-lights-cool-background_665346-41871.jpg?w=2000);
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #ffffffff;
        }
        .container {
            width: 60%;
            margin: auto;
            background: linear-gradient(to right,purple,blue,purple);
            padding:30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
            color:white;
        }
        input[type="text"], input[type="number"], textarea, select {
            width: 100%;
            padding: 8px;
            margin: 6px 0 12px 0;
            background:linear-gradient(white,white,white,black);
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        textarea {
            resize: vertical;
        }
        .radio-group {
            margin-bottom: 12px;
            color:white
        }
        input[type="submit"] {
            background-color: #0409ffff;
            border: solid 3px white;
            color: white;
            padding: 10px 16px;
            margin-left:300px;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background:linear-gradient(to right,purple,blue,purple);
            transform: scale(1.5);
            transition: ease 2s;
        }
        .hasil {
            margin-top: 20px;
            background: #ecf9f1;
            padding: 15px;
            border-radius: 10px;
            border-left: 5px solid #27ae60;
        }
        table {
            width: 100%;
        }
        table td {
            padding: 6px 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📋 FORM INPUT BIODATA</h2>
    <form method="POST">
        <label>Nama Lengkap:</label>
        <input type="text" name="nama_lengkap" required>
        
        <label>NISN:</label>
        <input type = "number" name="nis" required>

        <label>Jenis Kelamin:</label><br>
        <div class="radio-group">
            <input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki
            <input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan
        </div>

        <label>jurusan:</label>
        <select name="jurusan" required>
            <option value="">-- Pilih Jurusan --</option>
            <option value="RPL">RPL</option>
            <option value="TKJ">TKJ</option>
            <option value="DKV">DKV</option>
            <option value="LPB">LPB</option>
            <option value="TOI">TOI</option>
        </select>

        <label>Alamat Lengkap:</label>
        <textarea name="alamat" rows="3" required></textarea>

        <input type="submit" name="btn_submit" value="Kirim dan Tampilkan Biodata">
    </form>

    <?php
    // --------------- PROSES DATA ---------------
    if (isset($_POST['btn_submit'])) {
        // Ambil data dari form
        $nama       = $_POST['nama_lengkap'];
        $nis        = $_POST['nis'];
        $jk         = $_POST['jenis_kelamin'];
        $jurusan      = $_POST['jurusan'];
        $alamat     = $_POST['alamat'];

        // Tampilkan hasil
        echo "<div class='hasil'>";
        echo "<h3>✅ HASIL BIODATA ANDA</h3>";
        echo "<table>";
        echo "<tr><td><b>Nama Lengkap</b></td><td>: $nama</td></tr>";
        echo "<tr><td><b>NISN</b></td><td>: $nis</td></tr>";
        echo "<tr><td><b>Jenis Kelamin</b></td><td>: $jk</td></tr>";
        echo "<tr><td><b>Jurusan</b></td><td>: $jurusan</td></tr>";
        echo "<tr><td><b>Alamat</b></td><td>: $alamat</td></tr>";
        echo "</table>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>