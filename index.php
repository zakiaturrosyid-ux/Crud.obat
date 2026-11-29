<?php
include 'koneksi.php';

// 1. CREATE: Tambah Data Obat
if (isset($_POST['simpan'])) {
    $kode  = $_POST['kode_obat'];
    $nama  = $_POST['nama_obat'];
    $stok  = $_POST['stok'];
    $harga = $_POST['harga'];

    $query = "INSERT INTO obat (kode_obat, nama_obat, stok, harga) VALUES ('$kode', '$nama', '$stok', '$harga')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?pesan=tambah");
        exit;
    }
}

// 2. UPDATE: Simpan Perubahan Data Obat
if (isset($_POST['update'])) {
    $kode  = $_POST['kode_obat'];
    $nama  = $_POST['nama_obat'];
    $stok  = $_POST['stok'];
    $harga = $_POST['harga'];

    $query = "UPDATE obat SET nama_obat='$nama', stok='$stok', harga='$harga' WHERE kode_obat='$kode'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?pesan=ubah");
        exit;
    }
}

// 3. DELETE: Hapus Data Obat
if (isset($_GET['hapus'])) {
    $kode = $_GET['hapus'];
    $query = "DELETE FROM obat WHERE kode_obat='$kode'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?pesan=hapus");
        exit;
    }
}

// Ambil Data untuk Mode Edit jika tombol Edit diklik
$edit_mode = false;
$edit_data = ['kode_obat' => '', 'nama_obat' => '', 'stok' => '', 'harga' => ''];
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $kode_edit = $_GET['edit'];
    $res_edit  = mysqli_query($koneksi, "SELECT * FROM obat WHERE kode_obat='$kode_edit'");
    $edit_data = mysqli_fetch_assoc($res_edit);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Data Obat - Bootstrap 5</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3 class="mb-3 text-center fw-bold">Manajemen Data Obat (CRUD)</h3>

    <!-- Notifikasi Aksi -->
    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php
            if ($_GET['pesan'] == 'tambah') echo "Data obat berhasil ditambahkan!";
            elseif ($_GET['pesan'] == 'ubah') echo "Data obat berhasil diperbarui!";
            elseif ($_GET['pesan'] == 'hapus') echo "Data obat berhasil dihapus!";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Form Create & Update -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-semibold">
            <?= $edit_mode ? "Edit Data Obat (Kode: " . htmlspecialchars($edit_data['kode_obat']) . ")" : "Tambah Data Obat" ?>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <label class="form-label">Kode Obat</label>
                        <input type="number" name="kode_obat" class="form-control"
                               value="<?= htmlspecialchars($edit_data['kode_obat']) ?>"
                               <?= $edit_mode ? 'readonly' : 'required' ?>>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label">Nama Obat</label>
                        <input type="text" name="nama_obat" class="form-control"
                               value="<?= htmlspecialchars($edit_data['nama_obat']) ?>" required>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control"
                               value="<?= htmlspecialchars($edit_data['stok']) ?>" required>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control"
                               value="<?= htmlspecialchars($edit_data['harga']) ?>" required>
                    </div>
                </div>
                <div class="mt-3">
                    <?php if ($edit_mode): ?>
                        <button type="submit" name="update" class="btn btn-warning fw-semibold">Simpan Perubahan</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="simpan" class="btn btn-success w-100 fw-semibold">+ Simpan Data</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Read, Update & Delete -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white fw-semibold">Daftar Obat</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Obat</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = mysqli_query($koneksi, "SELECT * FROM obat ORDER BY kode_obat ASC");
                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['kode_obat']) ?></td>
                            <td><?= htmlspecialchars($row['nama_obat']) ?></td>
                            <td><?= htmlspecialchars($row['stok']) ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <a href="index.php?edit=<?= $row['kode_obat'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="index.php?hapus=<?= $row['kode_obat'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data obat ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>