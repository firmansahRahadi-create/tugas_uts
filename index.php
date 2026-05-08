<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding: 50px; }
        .table-container { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 2px solid #ddd; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Daftar Mahasiswa</h2>
        <a href="form.php" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>

    <div class="table-container">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>NIM</th>
                    <th>Nama Lengkap</th>
                    <th>Jurusan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($conn, "SELECT * FROM mahasiswa");
                $no = 1;
                while($row = mysqli_fetch_assoc($query)):
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <?php 
                        // Perbaikan: Menggunakan 'foto' sebagai key, bukan 'gambar_1.jpg'
                        $nama_file = $row['foto'];
                        $path = "uploads/" . $nama_file;
                        if (!empty($nama_file) && file_exists($path)) {
                            echo '<img src="'.$path.'" class="thumb">';
                        } else {
                            echo '<img src="https://via.placeholder.com/60" class="thumb">';
                        }
                        ?>
                    </td>
                    <td><span class="badge bg-secondary"><?= $row['nim']; ?></span></td>
                    <td class="fw-bold"><?= $row['nama']; ?></td>
                    <td><?= $row['jurusan']; ?></td>
                    <td class="text-center">
                        <a href="form.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>