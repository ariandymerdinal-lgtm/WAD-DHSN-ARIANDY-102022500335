<?php
include "koneksi.php";
$result = mysqli_query($koneksi, "select * from penerbit");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Penerbit</title>
    <style>
        /* halaman */
        body {
            margin: 0;
            font-family: Arial;
            background-color: #f2f6fa;
        }
        /* navbar */
        .navbar {
            background-color: #3498db;
            color: white;
            padding: 0 60px;
            height: 70px;
            display: flex;
            align-items: center;
        }
        .navbar h2 {
            margin: 0;
        }
        .menu {
            margin-left: 50px;
            height: 100%;
            display: flex;
        }
        .menu a {
            color: white;
            text-decoration: none;
            padding: 25px;
        }
        .menu a:hover {
            background-color: #2980b9;
        }
        .menu a.aktif {
            background-color: #2980b9;
            border-bottom: 4px solid white;
        }
        /* container */
        .container {
            background-color: white;
            width: 85%;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
        }
        /* judul */
        .judul {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .judul h1 {
            color: #1f3b5b;
            margin: 0;
        }
        .judul p {
            color: #777;
        }
        /* tombol tambah */
        .tambah {
            background-color: #3498db;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
        }
        .tambah:hover {
            background-color: #2980b9;
        }
        /* tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th {
            background-color: #3498db;
            color: white;
            padding: 15px;
            text-align: center;
            border: 1px solid white;
        }
        td {
            padding: 15px;
            text-align: center;
            border: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        /* tombol edit */
        .edit {
            background-color: #f1c40f;
            color: black;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 8px;
        }
        .edit:hover {
            background-color: #d4ac0d;
        }
        /* tombol hapus */
        .hapus {
            background-color: #e74c3c;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
        }
        .hapus:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <!-- navbar -->
    <div class="navbar">
        <h2>Perpustakaan</h2>
        <div class="menu">
            <a href="#">
                Beranda
            </a>
            <a class="aktif" href="index.php">
                Data Penerbit
            </a>
            <a href="#">
                Data Buku
            </a>
        </div>
    </div>
    <!-- isi halaman -->
    <div class="container">
        <div class="judul">
            <div>
                <h1>Data Penerbit</h1>
                <p>
                    Daftar penerbit buku pada sistem perpustakaan.
                </p>
            </div>
            <a class="tambah" href="tambah.php">
                + Tambah Penerbit
            </a>
        </div>
        <!-- tabel -->
        <table>
            <tr>
                <th>ID</th>
                <th>Nama Penerbit</th>
                <th>Kontak Sales</th>
                <th>Alamat</th>
                <th>Wilayah Asal</th>
                <th>Aksi</th>
            </tr>
            <?php while ($data = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td> <?php echo $data['id_penerbit']; ?> </td>
                <td> <?php echo $data['nama_penerbit']; ?> </td>
                <td> <?php echo $data['kontak_sales']; ?> </td>
                <td> <?php echo $data['alamat']; ?> </td>
                <td> <?php echo $data['wilayah_asal']; ?> </td>
                <td>
                    <a class="edit" href="edit.php?id=<?php echo $data['id_penerbit']; ?>">Edit</a>
                    <a class="hapus" href="hapus.php?id=<?php echo $data['id_penerbit']; ?>">Hapus</a>
                </td>
            </tr>
            <?php 
            } 
            ?>
        </table>
    </div>
</body>
</html>
