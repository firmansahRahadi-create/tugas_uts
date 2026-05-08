<?php 
include 'koneksi.php';
$id = isset($_GET['id']) ? $_GET['id'] : '';
$data = ['nim'=>'','nama'=>'','jurusan'=>'','foto'=>''];

if($id) {
    $res = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
    $data = mysqli_fetch_assoc($res);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h5 class="mb-0"><?= $id ? 'Edit' : 'Tambah'; ?> Data Mahasiswa</h5>
                </div>
                <div class="card-body p-4">
                    <form action="proses.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $id; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text" name="nim" class="form-control" value="<?= $data['nim']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" value="<?= $data['jurusan']; ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Foto Profil</label>
                            <?php if($id && !empty($data['foto'])): ?>
                                <div class="mb-2">
                                    <img src="uploads/<?= $data['foto']; ?>" width="80" class="rounded border shadow-sm">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="foto" class="form-control">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="simpan" class="btn btn-primary py-2">Simpan Data</button>
                            <a href="index.php" class="btn btn-light">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>