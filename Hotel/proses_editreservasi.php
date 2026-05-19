<?php
include 'koneksi.php';

$id = $_POST['id'];
$checkin = $_POST['tanggal_checkin'];
$checkout = $_POST['tanggal_checkout'];
$status = $_POST['status'];

$sql = "UPDATE reservasi SET tanggal_checkin='$checkin', tanggal_checkout='$checkout', status='$status' WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: reservasi.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
