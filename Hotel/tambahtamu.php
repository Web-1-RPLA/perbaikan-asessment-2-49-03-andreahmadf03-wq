<head>
    <title>4903 607062500021 Ahmad Andrei Fernandes</title>
</head>
<body>
    <h2>Tambah Tamu Baru</h2>
    <form action="proses_tambahtamu.php" method="POST">
        Nama Lengkap: <br><input type="text" name="nama"><br>
        No KTP: <br><input type="number" name="no_ktp"><br>
        No HP: <br><input type="number" name="no_hp"><br>
        Alamat: <br><input type="text" name="alamat"><br><br>
    <input type="submit" value="Simpan Tamu">
    <a href="tamu.php?id=<?php echo $row['id']; ?>">Batal</a>
</form>
</body>