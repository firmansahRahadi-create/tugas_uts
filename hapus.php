<?php
include 'koneksi.php';
$id = $_GET['id'];

$res = mysqli_query($conn, "SELECT foto FROM mahasiswa WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if (!empty($row['foto'])) {
    unlink("uploads/" . $row['foto']);
}

mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$id");
header("Location: index.php");
?>