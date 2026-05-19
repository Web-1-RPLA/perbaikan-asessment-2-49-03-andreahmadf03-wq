<?php
include 'koneksi.php';
$id = $_GET['id'];

// ambil id_kamar dulu supaya bisa update status kamar
$res = mysqli_query($conn, "SELECT id_kamar FROM reservasi WHERE id=$id");
$data = mysqli_fetch_assoc($res);
$id_kamar = $data['id_kamar'];

$sql = "DELETE FROM reservasi WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    mysqli_query($conn, "UPDATE kamar SET status='Tersedia' WHERE id='$id_kamar'");
    header("Location: reservasi.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
