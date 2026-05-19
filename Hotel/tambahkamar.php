<head>
    <title>4903 607062500021 Ahmad Andrei Fernandes</title>
</head>

<body>
    <h2>Tambah Kamar Baru</h2>

    <form action="proses_tambahkamar.php" method="POST">

        Nomor Kamar: <br>
        <input type="number" name="nomor_kamar" required>
        <br><br>

        <label for="tipe_kamar">Tipe:</label><br>
        <select id="tipe_kamar" name="tipe_kamar" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="Single">Tipe A</option>
            <option value="Double">Tipe B</option>
            <option value="Suite">Tipe C</option>
        </select>
        <br><br>

        Harga per Malam: <br>
        <input type="number" name="harga_per_malam" required>
        <br><br>

        <label for="status">Status:</label><br>
        <select id="status" name="status" required>
            <option value="">-- Pilih Status --</option>
            <option value="Tersedia">Tersedia</option>
            <option value="Tidak Tersedia">Tidak Tersedia</option>
        </select>
        <br><br>

        <input type="submit" value="Simpan Kamar">

    </form>
</body>