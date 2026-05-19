<html>
<head>
    <title>4904 607062500027 Queen Keino Pala</title>
    <style>
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: rgb(255, 254, 254);
        }
        tr:nth-child(even) {
            background-color: #ffffff;
        }
        tr:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <h1>Data Kamar</h1>
        <a href="index.php">Home</a>
        <a href="tambahkamar.php">Tambah Kamar</a>
    </h1>
    <?php
    require_once "koneksi.php";

    $sql = "SELECT * from kamar order by id DESC" ;
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0){
    ?>

    <script>
        function confirmDelete(id) {
            return confirm("Yakin ingin menghapus");
        }
    </script>
	<table>
	<tr>
        <th>No</th>
		<th>Nomor Kamar</th>
		<th>Tipe</th>
		<th>Harga/Malam</th>
        <th>Status</th>
        <th>Aksi</th>
	<tr>

    <?php
    $nomor = 0;
	while ($row = mysqli_fetch_array($result)){
		$nomor++;
	?>

	<tr> 
        <td><?php echo $nomor; ?></td>
		<td><?php echo $row['nomor_kamar']; ?><br/></td>
        <td><?php echo $row['tipe_kamar']; ?><br/></td>
        <td><?php echo $row['harga_per_malam']; ?><br/></td>
        <td><?php echo $row['status']; ?><br/></td>
        
        <td>
            <a href="editkamar.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="hapuskamar.php?id=<?php echo $row['id']; ?>" onclick="return confirmDelete()">Hapus</a>
        </td>
    </tr>
    <?php
        }
    } else {
        echo '<div class="empty-message">Belum ada data kamar</div>';
    }
    ?>
    </table>
</body>
</html>