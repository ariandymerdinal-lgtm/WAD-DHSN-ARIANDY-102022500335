<?php
include "koneksi.php";
$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM penerbit WHERE id_penerbit='$id'");
header("Location: index.php");
?>
