
<?php
// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Proses simpan data jika tombol tambah ditekan
if (isset($_POST['submit'])) {

    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jumlah  = (int) $_POST['jumlah'];
    $harga   = (int) $_POST['harga'];
    $barcode = rand(100000, 999999);
    $tanggal = date('Y-m-d H:i:s');

    // Query INSERT menggunakan nama tabel yang benar
    $query = "INSERT INTO `data barang`
              (nama, jumlah, harga, barcode, tanggal)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "siiis",
            $nama,
            $jumlah,
            $harga,
            $barcode,
            $tanggal
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                alert('Data berhasil ditambahkan!');
                window.location='index.php';
            </script>";
            exit;
        } else {
            echo "<script>
                alert('Gagal menambahkan data: " .
                addslashes(mysqli_stmt_error($stmt)) . "');
            </script>";
        }

        mysqli_stmt_close($stmt);

    } else {
        die("Query gagal: " . mysqli_error($koneksi));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>AdminLTE 3 | Tambah Data Barang</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <!-- Navbar Atas -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <a href="index.php" class="nav-link">Home</a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <a href="#" class="nav-link">Contact</a>
            </li>

        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <!-- Brand Logo -->
        <a href="index.php" class="brand-link">
            <span class="brand-text font-weight-light ml-2">AdminLTE 3</span>
        </a>

        <div class="sidebar">

            <!-- User Panel -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">

                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-white ml-1"></i>
                </div>

                <div class="info">
                    <a href="#" class="d-block">Admin</a>
                </div>

            </div>

            <!-- Search -->
            <div class="form-inline mt-2">
                <div class="input-group" data-widget="sidebar-search">

                    <input class="form-control form-control-sidebar"
                           type="search"
                           placeholder="Search"
                           aria-label="Search">

                    <div class="input-group-append">
                        <button class="btn btn-sidebar">
                            <i class="fas fa-search fa-fw"></i>
                        </button>
                    </div>

                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">

                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu"
                    data-accordion="false">

                    <li class="nav-header">DAFTAR MENU</li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Data Barang</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="mahasiswa.php" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Data Mahasiswa</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="akun.php" class="nav-link">
                            <i class="nav-icon fas fa-user-cog"></i>
                            <p>Data Akun</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="logout.php" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">

        <!-- Content Header -->
        <div class="content-header">

            <div class="container-fluid">

                <div class="row mb-2">

                    <div class="col-sm-6">
                        <h1 class="m-0">Tambah Data Barang</h1>
                    </div>

                </div>

            </div>

        </div>

        <!-- Main Content -->
        <section class="content">

            <div class="container-fluid">

                <div class="card">

                    <form action="" method="post">

                        <div class="card-body">

                            <!-- Nama Barang -->
                            <div class="form-group">
                                <label for="nama">Nama Barang</label>

                                <input type="text"
                                       name="nama"
                                       class="form-control"
                                       id="nama"
                                       placeholder="Nama Barang..."
                                       required>
                            </div>

                            <!-- Jumlah -->
                            <div class="form-group">
                                <label for="jumlah">Jumlah</label>

                                <input type="number"
                                       name="jumlah"
                                       class="form-control"
                                       id="jumlah"
                                       placeholder="Jumlah Barang..."
                                       min="1"
                                       required>
                            </div>

                            <!-- Harga -->
                            <div class="form-group">
                                <label for="harga">Harga Barang</label>

                                <input type="number"
                                       name="harga"
                                       class="form-control"
                                       id="harga"
                                       placeholder="Harga Barang..."
                                       min="0"
                                       required>
                            </div>

                        </div>

                        <!-- Tombol -->
                        <div class="card-footer clearfix">

                            <button type="submit"
                                    name="submit"
                                    class="btn btn-primary float-right">

                                <i class="fas fa-plus"></i> Tambah

                            </button>

                            <a href="index.php" class="btn btn-secondary">
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </section>

    </div>

</div>

<!-- Script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
