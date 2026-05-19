<?php
require_once "koneksi.php";

$nomor_kamar = $_POST['nomor_kamar'];
$tipe_kamar = $_POST['tipe_kamar'];
$harga_per_malam = $_POST['harga_per_malam'];
$status = $_POST['status'];

$sql = "UPDATE kamar SET nomor_kamar='$nomor_kamar', tipe_kamar='$tipe_kamar', harga_per_malam='$harga_per_malam', status='$status' WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "<p>Data berhasil diupdate.</p>";
} else {
    echo "<p>Error: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);