
<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kontak = $_POST['kontak'];
    $alamat = $_POST['alamat'];
    $wilayah = $_POST['wilayah'];

mysqli_query($koneksi, "INSERT INTO penerbit VALUES (NULL, '$nama', '$kontak', '$alamat', '$wilayah')");
header("Location: index.php");
exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penerbit</title>
    <style>
        /* halaman */
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f2f6fa;
        }
        /* navbar */
        .navbar {
            background-color: #3498db;
            color: white;
            height: 70px;
            padding: 0 60px;
            display: flex;
            align-items: center;
        }
        .navbar h2 {
            margin: 0;
        }
        .menu {
            margin-left: 50px;
            display: flex;
            height: 100%;
        }
        .menu a {
            color: white;
            text-decoration: none;
            padding: 25px;
        }
        .menu a:hover,
        .menu a.aktif {
            background-color: #2980b9;
        }
        /* container */
        .container {
            width: 80%;
            max-width: 1320px;
            margin: 25px auto;
            display: flex;
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px #ccc;
        }
        /* bagian kiri */
        .kiri {
            width: 40%;
            background-color: #eaf5ff;
            padding: 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .logo {
            font-size: 75px;
            margin-bottom: 15px;
        }
        .kiri h1 {
            color: #1f3b5b;
            font-size: 32px;
            margin: 10px 0;
        }
        .kiri p {
            color: #777;
            line-height: 1.5;
            margin: 10px 0;
        }
        /* bagian kanan */
        .kanan {
            width: 60%;
            padding: 25px 40px;
        }
        .kanan h2 {
            color: #1f3b5b;
            margin-top: 0;
            margin-bottom: 20px;
        }
        /* label */
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #1f3b5b;
        }
        /* input */
        .input-group {
            display: flex;
            margin-bottom: 12px;
        }
        .icon {
            width: 48px;
            min-width: 48px;
            background-color: #eaf5ff;
            border: 1px solid #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            border-radius: 8px 0 0 8px;
            flex-shrink: 0;
        }
        .input-box {
            flex: 1;
            min-width: 0;
        }
        input,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            font-family: Arial, sans-serif;
            font-size: 15px;
            border-radius: 0 8px 8px 0;
        }
        input {
            height: 42px;
        }
        textarea {
            height: 70px;
            resize: vertical;
        }
        /* icon alamat */
        .input-group.alamat .icon {
            height: 70px;
        }
        /* tombol */
        .tombol {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-top: 15px;
        }
        .kembali,
        .simpan {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 15px;
            text-decoration: none;
            cursor: pointer;
        }
        .kembali {
            border: 2px solid #3498db;
            color: #3498db;
            background-color: white;
        }
        .kembali:hover {
            background-color: #eaf5ff;
        }
        .simpan {
            background-color: #3498db;
            color: white;
            border: none;
        }
        .simpan:hover {
            background-color: #2980b9;
        }

        /* layar kecil */
        @media (max-width: 850px) {
            .navbar {
                padding: 0 20px;
            }
            .menu {
                margin-left: 15px;
            }
            .menu a {
                padding: 25px 12px;
            }
            .container {
                width: 94%;
                flex-direction: column;
                margin: 20px auto;
            }
            .kiri,
            .kanan {
                width: 100%;
                padding: 25px;
            }
            .logo {
                font-size: 55px;
            }
            .kiri h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <!-- navbar -->
    <div class="navbar">
        <h2>Perpustakaan</h2>
        <div class="menu">
            <a href="#">Beranda</a>
            <a class="aktif" href="index.php">Data Penerbit</a>
            <a href="#">Data Buku</a>
        </div>
    </div>

    <!-- container -->
    <div class="container">
        <!-- bagian kiri -->
        <div class="kiri">
            <div class="logo">📚</div>
            <h1>Tambah Penerbit</h1>
            <p>
                Tambahkan data penerbit buku baru
                ke dalam sistem perpustakaan.
            </p>
        </div>

        <!-- bagian kanan -->
        <div class="kanan">
            <h2>Data Penerbit</h2>

            <!-- form -->
            <form action="tambah.php" method="post">
                <!-- nama penerbit -->
                <label>Nama Penerbit</label>
                <div class="input-group">
                    <div class="icon">🏢</div>
                    <div class="input-box">
                        <input type="text" name="nama" placeholder="Masukkan nama penerbit" required>
                    </div>
                </div>

                <!-- kontak sales -->
                <label>Kontak Sales</label>
                <div class="input-group">
                    <div class="icon">📞</div>
                    <div class="input-box">
                        <input type="text" name="kontak" placeholder="Masukkan kontak sales">
                    </div>
                </div>

                <!-- alamat -->
                <label>Alamat</label>
                <div class="input-group alamat">
                    <div class="icon">📍</div>
                    <div class="input-box">
                        <textarea name="alamat" placeholder="Masukkan alamat penerbit"></textarea>
                    </div>
                </div>

                <!-- wilayah asal -->
                <label>Wilayah Asal</label>
                <div class="input-group">
                    <div class="icon">🌐</div>
                    <div class="input-box">
                        <input type="text" name="wilayah" placeholder="Masukkan wilayah asal">
                    </div>
                </div>

                <!-- tombol -->
                <div class="tombol">
                    <a class="kembali" href="index.php">← Kembali</a>
                    <button class="simpan" type="submit" name="simpan">💾 Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
