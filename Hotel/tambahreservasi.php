<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>4903 607062500021 Ahmad Andrei Fernandes</title>
</head>
<body>
    <h2>Tambah Reservasi Baru</h2>
    <form action="proses_tambahreservasi.php" method="POST">

        <label>Tamu:</label><br>
        <select name="id_tamu" required>
            <?php
            $resultTamu = mysqli_query($conn, "SELECT * FROM tamu");
            while ($row = mysqli_fetch_assoc($resultTamu)) {
                echo "<option value='{$row['id']}'>{$row['nama']} ({$row['no_ktp']})</option>";
            }
            ?>
        </select><br><br>

        <label>Kamar:</label><br>
        <select name="id_kamar" required>
            <?php
            $resultKamar = mysqli_query($conn, "SELECT * FROM kamar WHERE status='Tersedia'");
            while ($row = mysqli_fetch_assoc($resultKamar)) {
                echo "<option value='{$row['id']}'>Nomor {$row['nomor_kamar']} - {$row['tipe_kamar']}</option>";
            }
            ?>
        </select><br><br>

        <label>Check-in:</label><br>
        <input type="date" name="tanggal_checkin" required><br><br>
        <label>Check-out:</label><br>
        <input type="date" name="tanggal_checkout" required><br><br>

        <label>Status:</label><br>
        <select name="status" required>
            <option value="Aktif">Aktif</option>
            <option value="Selesai">Selesai</option>
            <option value="Batal">Batal</option>
        </select><br><br>

        <input type="submit" value="Simpan Reservasi">
        <a href="reservasi.php">Batal</a>
    </form>
</body>
</html>
