<?php
include 'koneksi.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM reservasi WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>4904 607062500027 Queen Keino Pala</title>
</head>
<body>
    <h2>Edit Reservasi</h2>
    <form action="proses_editreservasi.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        Tanggal Check-in: <input type="date" name="tanggal_checkin" value="<?php echo $row['tanggal_checkin']; ?>"><br><br>
        Tanggal Check-out: <input type="date" name="tanggal_checkout" value="<?php echo $row['tanggal_checkout']; ?>"><br><br>
        Status:
        <select name="status">
            <option value="Aktif" <?php if($row['status']=='Aktif') echo 'selected'; ?>>Aktif</option>
            <option value="Selesai" <?php if($row['status']=='Selesai') echo 'selected'; ?>>Selesai</option>
            <option value="Batal" <?php if($row['status']=='Batal') echo 'selected'; ?>>Batal</option>
        </select><br><br>
        <input type="submit" value="Update Reservasi">
        <a href="reservasi.php">Batal</a>
    </form>
</body>
</html>
