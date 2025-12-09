<?php
    include 'koneksi.php';

    // --- LOGIC CRUD ---

    // 1. Tambah Data
    if (isset($_POST['simpan'])) {
        $nama      = $_POST['nama_obat'];
        $deskripsi = $_POST['deskripsi']; // Baru
        $jenis     = $_POST['id_jenis'];
        $harga     = $_POST['harga'];
        $stok      = $_POST['stok'];

        // Upload Gambar
        $gambar     = $_FILES['gambar']['name'];
        $tmp        = $_FILES['gambar']['tmp_name'];
        $new_gambar = date('dmYHis') . $gambar;
        $path       = "uploads/" . $new_gambar;

        if (move_uploaded_file($tmp, $path)) {
            $query = "INSERT INTO obat (nama_obat, deskripsi, id_jenis, harga, stok, gambar) VALUES ('$nama', '$deskripsi', '$jenis', '$harga', '$stok', '$new_gambar')";
            mysqli_query($conn, $query);
        }
        header("Location: index.php");
    }

    // 2. Update Data
    if (isset($_POST['update'])) {
        $id        = $_POST['id'];
        $nama      = $_POST['nama_obat'];
        $deskripsi = $_POST['deskripsi']; // Baru
        $jenis     = $_POST['id_jenis'];
        $harga     = $_POST['harga'];
        $stok      = $_POST['stok'];

        // Cek jika gambar diganti
        if ($_FILES['gambar']['name'] != "") {
            $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM obat WHERE id='$id'"));
            unlink("uploads/" . $data['gambar']); // Hapus gambar lama

            $gambar     = $_FILES['gambar']['name'];
            $tmp        = $_FILES['gambar']['tmp_name'];
            $new_gambar = date('dmYHis') . $gambar;
            move_uploaded_file($tmp, "uploads/" . $new_gambar);

            $query = "UPDATE obat SET nama_obat='$nama', deskripsi='$deskripsi', id_jenis='$jenis', harga='$harga', stok='$stok', gambar='$new_gambar' WHERE id='$id'";
        } else {
            $query = "UPDATE obat SET nama_obat='$nama', deskripsi='$deskripsi', id_jenis='$jenis', harga='$harga', stok='$stok' WHERE id='$id'";
        }
        mysqli_query($conn, $query);
        header("Location: index.php");
    }

    // 3. Hapus Data
    if (isset($_GET['hapus'])) {
        $id   = $_GET['hapus'];
        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM obat WHERE id='$id'"));
        if (file_exists("uploads/" . $data['gambar'])) {
            unlink("uploads/" . $data['gambar']);
        }
        mysqli_query($conn, "DELETE FROM obat WHERE id='$id'");
        header("Location: index.php");
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apotek Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f2f5; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
       .navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: linear-gradient(135deg, #13131490 30%, #c8ba2590 100%);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
}

.navbar-brand {
    font-weight: 700;
    color: white !important;
    text-shadow: 0 2px 4px rgba(0,0,0,0.5);
}

.nav-link {
    color: rgba(255, 255, 255, 0.8) !important;
    transition: 0.3s;
    font-weight: 500;
}

.nav-link:hover, .nav-link.active {
    color: #434340ff !important;
}

.nav-close { color: #ff4d4d !important; }
.nav-close:hover { color: #dd1010ff !important; }
        .img-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 10px; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .animate-table { animation: fadeInUp 0.6s ease-in-out; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        /* Style khusus Detail Modal */
        .detail-img { width: 100%; height: 250px; object-fit: cover; border-radius: 10px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-4 p-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="fa-solid fa-pills me-2"></i>Apotek Kita
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
           <ul class="navbar-nav ms-auto text-center">
    <li class="nav-item">
        <a class="nav-link                                                                                                                                                                                                                                                                                                                                                                                                    <?php echo(basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">Data Obat</a>
    </li>
    <li class="nav-item">
        <a class="nav-link                                                                                                                                                                                                                                                                                                                                                                                                    <?php echo(basename($_SERVER['PHP_SELF']) == 'jenis.php') ? 'active' : ''; ?>" href="jenis.php">Jenis Obat</a>
    </li>
    <li class="nav-item">
        <a class="nav-link nav-close text-danger" href="index.php"><i class="fa-solid fa-sign-out-alt"></i> Keluar</a>
    </li>
</ul>
        </div>
    </div>
</nav>


<div class="container animate-table">
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-secondary">Stok Obat Tersedia</h4>
            <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fa-solid fa-plus me-2"></i>Tambah Obat
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query  = "SELECT obat.*, jenis_obat.nama_jenis FROM obat JOIN jenis_obat ON obat.id_jenis = jenis_obat.id ORDER BY obat.id DESC";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                    <tr>
                        <td><img src="uploads/<?php echo $row['gambar']; ?>" class="img-thumb" alt="Obat"></td>
                        <td class="fw-bold"><?php echo $row['nama_obat']; ?></td>
                        <td><span class="badge bg-info text-dark"><?php echo $row['nama_jenis']; ?></span></td>
                        <td>Rp                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['stok']; ?> pcs</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-info mx-1" data-bs-toggle="modal" data-bs-target="#detail<?php echo $row['id']; ?>" title="Lihat Detail"><i class="fa-solid fa-eye"></i></button>
                            <button class="btn btn-sm btn-outline-warning mx-1" data-bs-toggle="modal" data-bs-target="#edit<?php echo $row['id']; ?>" title="Edit"><i class="fa-solid fa-pen"></i></button>
                            <a href="index.php?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger mx-1" onclick="return confirm('Hapus data ini?')" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>

                    <div class="modal fade" id="detail<?php echo $row['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header border-0">
                                    <h5 class="modal-title fw-bold text-primary">Detail Produk</h5>

                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-5 mb-3">
                                            <img src="uploads/<?php echo $row['gambar']; ?>" class="detail-img shadow-sm" alt="Gambar Obat">
                                        </div>
                                        <div class="col-md-7">
                                            <h3 class="fw-bold"><?php echo $row['nama_obat']; ?></h3>
                                            <span class="badge bg-secondary mb-3"><?php echo $row['nama_jenis']; ?></span>
                                            <h4 class="text-success fw-bold mb-3">Rp<?php echo number_format($row['harga'], 0, ',', '.'); ?></h4>
                                            <p class="text-muted">Stok Tersedia: <strong><?php echo $row['stok']; ?> pcs</strong></p>
                                            <hr>
                                            <p class="fw-bold mb-1">Deskripsi & Indikasi:</p>
                                            <p class="text-secondary">
                                                 <?php echo nl2br(htmlspecialchars($row['deskripsi'])); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="edit<?php echo $row['id']; ?>">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Obat</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <div class="mb-2">
                                            <label>Nama Obat</label>
                                            <input type="text" name="nama_obat" class="form-control" value="<?php echo $row['nama_obat']; ?>" required>
                                        </div>
                                        <div class="mb-2">
                                            <label>Deskripsi</label>
                                            <textarea name="deskripsi" class="form-control" rows="3" required><?php echo $row['deskripsi']; ?></textarea>
                                        </div>
                                        <div class="mb-2">
                                            <label>Jenis</label>
                                            <select name="id_jenis" class="form-select">
                                                <?php
                                                    // Reset pointer data jenis obat agar bisa dipanggil berulang
                                                        $jenis = mysqli_query($conn, "SELECT * FROM jenis_obat");
                                                        while ($j = mysqli_fetch_assoc($jenis)) {
                                                            $selected = ($j['id'] == $row['id_jenis']) ? 'selected' : '';
                                                            echo "<option value='{$j['id']}' $selected>{$j['nama_jenis']}</option>";
                                                        }
                                                    ?>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-2">
                                                <label>Harga</label>
                                                <input type="number" name="harga" class="form-control" value="<?php echo $row['harga']; ?>" required>
                                            </div>
                                            <div class="col mb-2">
                                                <label>Stok</label>
                                                <input type="number" name="stok" class="form-control" value="<?php echo $row['stok']; ?>" required>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label>Ganti Gambar (Opsional)</label>
                                            <input type="file" name="gambar" class="form-control">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php }?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Obat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Obat</label>
                        <input type="text" name="nama_obat" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Obat</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Contoh: Obat untuk meredakan sakit kepala..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Obat</label>
                        <select name="id_jenis" class="form-select" required>
                            <option value="">Pilih Jenis...</option>
                            <?php
                                $jenis = mysqli_query($conn, "SELECT * FROM jenis_obat");
                                while ($j = mysqli_fetch_assoc($jenis)) {
                                    echo "<option value='{$j['id']}'>{$j['nama_jenis']}</option>";
                                }
                            ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>
                        <div class="col mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar Produk</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>