<?php
require_once "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM kamar WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Kamar</title>
<body>
    <h1 align="center">Edit Kamar</h1>

    <form action="proses_editkamar.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    Nomor Kamar: <br><input type="text" name="kamar" value="<?php echo $row['nomor_kamar']; ?>"><br>
        <label for="tipe">Tipe:</label><br>
        <select id="tipe" name="tipe" required>
            <option value="produkA">Tipe A</option>
            <option value="produkB">Tipe B</option>
            <option value="produkC">Tipe C</option> 
        </select><br>
        Harga per Malam: <br><input type="text" name="harga" value="<?php echo $row['harga_per_malam']; ?>"><br>
        <label for="status">Status:</label><br>
        <select id="status" name="status" required>
            <option value="produkA">Tersedia</option>
            <option value="produkB">Tidak Tersedia</option>
        </select><br>
    <button type="submit">Update Tamu</button>
</form>
</body>