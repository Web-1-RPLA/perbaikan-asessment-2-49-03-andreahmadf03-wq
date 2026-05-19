<?php
require_once "koneksi.php";

$nama = $_POST['nama'];
$no_ktp = $_POST['no_ktp'];
$no_hp = $_POST['no_hp'];
$alamat = $_POST['alamat'];

$sql = "INSERT INTO tamu (nama, no_ktp, no_hp, alamat) VALUES ('$nama', '$no_ktp', '$no_hp', '$alamat')";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil disimpan!";
    header("refresh:2;url=index.php");
} else {
    echo "Gagal menyimpan data.";
}
?>