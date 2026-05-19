<html>
<head>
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
    <title>4903 607062500021 Ahmad Andrei Fernandes</title>
</head>
<body>
    <h1>Data Tamu</h1>
        <a href="index.php">Home</a>
        <a href="tambahtamu.php">Tambah Tamu</a>
    </h1>
    <?php
    require_once "koneksi.php";

    $sql = "SELECT * from tamu order by id DESC" ;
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
		<th>Nama</th>
		<th>No KTP</th>
		<th>No HP</th>
        <th>Alamat</th>
        <th>Aksi</th>
	<tr>

    <?php
    $nomor = 0;
	while ($row = mysqli_fetch_array($result)){
		$nomor++;
	?>

	<tr> 
        <td><?php echo $nomor; ?></td>
		<td><?php echo $row['nama']; ?><br/></td>
        <td><?php echo $row['no_ktp']; ?><br/></td>
        <td><?php echo $row['no_hp']; ?><br/></td>
        <td><?php echo $row['alamat']; ?><br/></td>

        <td>
            <a href="edittamu.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="hapustamu.php?id=<?php echo $row['id']; ?>" onclick="return confirmDelete()">Hapus</a>
        </td>
    </tr>
    <?php
        }
    } else {
        echo '<div class="empty-message">Belum ada data tamu</div>';
    }
    ?>
    </table>
</body>
</html>