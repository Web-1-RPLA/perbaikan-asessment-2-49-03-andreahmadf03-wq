<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>4903 607062500021 Ahmad Andrei Fernandes</title>
</head>
<body>
    <h2>Data Reservasi</h2>
    <a href="index.php">Home</a> | <a href="tambahReservasi.php">Tambah Reservasi</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Tamu</th>
            <th>Kamar</th>
            <th>Tipe</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php
        $sql = "SELECT r.id, t.nama, k.nomor_kamar, k.tipe_kamar, 
                       r.tanggal_checkin, r.tanggal_checkout, r.status
                FROM reservasi r
                INNER JOIN tamu t ON r.id_tamu = t.id
                INNER JOIN kamar k ON r.id_kamar = k.id";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nama']}</td>
                        <td>{$row['nomor_kamar']}</td>
                        <td>{$row['tipe_kamar']}</td>
                        <td>{$row['tanggal_checkin']}</td>
                        <td>{$row['tanggal_checkout']}</td>
                        <td>{$row['status']}</td>
                        <td>
                            <a href='editReservasi.php?id={$row['id']}'>Edit</a> |
                            <a href='hapusReservasi.php?id={$row['id']}' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>Belum ada data reservasi.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
