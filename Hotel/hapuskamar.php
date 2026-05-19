<?php
require_once "koneksi.php";

$sql = "DELETE FROM kamar WHERE id =" . $_GET['id'];

if (mysqli_query($conn, $sql)) {
    header("refresh:1;url=index.php");
    echo "<p>Data berhasil dihapus.</p>";
} else {
    echo "<p>Data gagal dihapus.</p>";
}
?>