<?php
include 'koneksi.php';

if(isset($_POST['simpan'])) {
    $id      = $_POST['id'];
    $nim     = $_POST['nim'];
    $nama    = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    
    $foto_nama = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];

    if($foto_nama != "") {
        $ext = pathinfo($foto_nama, PATHINFO_EXTENSION);
        $foto_baru = time() . '.' . $ext;
        move_uploaded_file($foto_tmp, 'uploads/' . $foto_baru);
    } else {
        if($id) {
            $old = mysqli_query($conn, "SELECT foto FROM mahasiswa WHERE id=$id");
            $row = mysqli_fetch_assoc($old);
            $foto_baru = $row['foto'];
        } else {
            $foto_baru = "";
        }
    }

    if($id) {
        $query = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan', foto='$foto_baru' WHERE id=$id";
    } else {
        $query = "INSERT INTO mahasiswa (nim, nama, jurusan, foto) VALUES ('$nim', '$nama', '$jurusan', '$foto_baru')";
    }

    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Data Berhasil Disimpan'); window.location='index.php';</script>";
    }
}
?>