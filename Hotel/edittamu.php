<?php
require_once "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tamu WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Tamu</title>
<body>
    <h1 align="center">Edit Tamu</h1>

    <form action="proses_edittamu.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
        Nama Lengkap: <br><input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br>
        No KTP: <br><input type="text" name="no_ktp" value="<?php echo $row['no_ktp']; ?>"><br>
        No HP: <br><input type="text" name="no_hp" value="<?php echo $row['no_hp']; ?>"><br>
        Alamat: <br><input type="text" name="alamat" value="<?php echo $row['alamat']; ?>" cols="50" rows="10"></textarea><br><br>
    <button type="submit">Update Tamu</button>
</form>
</body>