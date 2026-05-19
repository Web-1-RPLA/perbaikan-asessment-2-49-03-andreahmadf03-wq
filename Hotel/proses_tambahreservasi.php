<?php
include 'koneksi.php';

$id_tamu = $_POST['id_tamu'];
$id_kamar = $_POST['id_kamar'];
$checkin = $_POST['tanggal_checkin'];
$checkout = $_POST['tanggal_checkout'];
$status = $_POST['status'];

$sql = "INSERT INTO reservasi (id_tamu, id_kamar, tanggal_checkin, tanggal_checkout, status)
        VALUES ('$id_tamu','$id_kamar','$checkin','$checkout','$status')";

if (mysqli_query($conn, $sql)) {
    mysqli_query($conn, "UPDATE kamar SET status='Terisi' WHERE id='$id_kamar'");
    header("Location: reservasi.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
