<?php
require_once "koneksi.php";

$id = $_POST['id']; // WAJIB ADA

$nama = $_POST['nama'];
$no_ktp = $_POST['no_ktp'];
$no_hp = $_POST['no_hp'];
$alamat = $_POST['alamat'];

$sql = "UPDATE tamu 
SET 
nama='$nama',
no_ktp='$no_ktp',
no_hp='$no_hp',
alamat='$alamat'
WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil diupdate!";
    header("refresh:2;url=tamu.php");
} else {
    echo "Gagal update data: " . mysqli_error($conn);
}
?>