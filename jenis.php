<?php
    include 'koneksi.php';

    // Logic Tambah / Edit / Hapus
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama_jenis'];
        mysqli_query($conn, "INSERT INTO jenis_obat (nama_jenis) VALUES ('$nama')");
        header("Location: jenis.php");
    }
    if (isset($_POST['update'])) {
        $id   = $_POST['id'];
        $nama = $_POST['nama_jenis'];
        mysqli_query($conn, "UPDATE jenis_obat SET nama_jenis='$nama' WHERE id='$id'");
        header("Location: jenis.php");
    }
    if (isset($_GET['hapus'])) {
        $id = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM jenis_obat WHERE id='$id'");
        header("Location: jenis.php");
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jenis Obat - Apotek Modern</title>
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
        .table-hover tbody tr:hover { background-color: #f8f9fa; transform: scale(1.01); transition: 0.2s; }
        .btn-custom { border-radius: 50px; padding: 8px 20px; }
        .animate-up { animation: fadeInUp 0.5s ease-in-out; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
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
        <a class="nav-link                                                                                                                                                                     <?php echo(basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">Data Obat</a>
    </li>
    <li class="nav-item">
        <a class="nav-link                                                                                                                                             <?php echo(basename($_SERVER['PHP_SELF']) == 'jenis.php') ? 'active' : ''; ?>" href="jenis.php">Jenis Obat</a>
    </li>
    <li class="nav-item">
        <a class="nav-link nav-close text-warning" href="index.php"><i class="fa-solid fa-sign-out-alt"></i> Keluar</a>
    </li>
</ul>
        </div>
    </div>
</nav>

<div class="container animate-up">
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card p-4">
                <h5 class="fw-bold mb-3 text-primary">Tambah Jenis</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Jenis</label>
                        <input type="text" name="nama_jenis" class="form-control" required placeholder="Contoh: Sirup">
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary w-100 btn-custom">Simpan</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4">
                <h5 class="fw-bold mb-3 text-secondary">Daftar Jenis Obat</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Jenis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no     = 1;
                                $result = mysqli_query($conn, "SELECT * FROM jenis_obat ORDER BY id DESC");
                                while ($row = mysqli_fetch_assoc($result)) {
                                ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_jenis']); ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm btn-custom text-white" data-bs-toggle="modal" data-bs-target="#edit<?php echo $row['id']; ?>"><i class="fa-solid fa-pen"></i></button>
                                    <a href="jenis.php?hapus=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-custom" onclick="return confirm('Yakin hapus?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>

                            <div class="modal fade" id="edit<?php echo $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Jenis</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <input type="text" name="nama_jenis" class="form-control" value="<?php echo $row['nama_jenis']; ?>" required>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="update" class="btn btn-primary">Update</button>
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
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>