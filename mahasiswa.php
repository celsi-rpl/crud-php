<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "<script>
        alert('Anda tidak memiliki hak akses!');
        location.href='index.php';
    </script>";
    exit;
}

// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$title = 'Data Mahasiswa';

// Query data mahasiswa
$query_tampil = mysqli_query(
    $koneksi,
    "SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdminLTE 3 | Data Mahasiswa</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- DataTables CSS Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        /* Area tabel - Scrollbar horizontal dihilangkan */
        .area-tabel {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden !important;
        }

        /* Tabel utama */
        .table-mahasiswa {
            width: 100% !important;
            max-width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        /* Isi tabel */
        .table-mahasiswa th,
        .table-mahasiswa td {
            padding: 9px 6px;
            vertical-align: middle;
            overflow-wrap: anywhere;
            word-break: normal;
            font-size: 13px;
        }

        .table-mahasiswa thead th {
            text-align: center;
            white-space: normal;
            background-color: #fff;
        }

        /* Mengatur posisi isi tabel agar sejajar di tengah */
        .table td,
        .table th {
        vertical-align: middle !important;
        }

        /* Lebar kolom */
        .table-mahasiswa .kolom-no { width: 6%; text-align: center; }
        .table-mahasiswa .kolom-nama { width: 13%; }
        .table-mahasiswa .kolom-jurusan { width: 13%; }
        .table-mahasiswa .kolom-jk { width: 9%; text-align: center; white-space: nowrap; }
        .table-mahasiswa .kolom-telepon { width: 10%; }
        .table-mahasiswa .kolom-alamat { width: 10%; }
        .table-mahasiswa .kolom-email { width: 17%; }
        .table-mahasiswa .kolom-foto { width: 7%; text-align: center; }
        .table-mahasiswa .kolom-aksi { width: 17%; text-align: center; padding-left: 4px; padding-right: 4px; }

        /* Foto mahasiswa */
        .foto-mahasiswa {
            display: block;
            width: 48px;
            height: 62px;
            max-width: 100%;
            object-fit: cover;
            margin: 0 auto;
            border-radius: 3px;
        }

        /* Tombol aksi */
        .aksi-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: nowrap;
            gap: 3px;
            width: 100%;
        }

        .btn-action {
            display: inline-flex;
            flex: 1 1 0;
            min-width: 0;
            justify-content: center;
            align-items: center;
            gap: 3px;
            height: 29px;
            padding: 2px 3px;
            font-size: 10px;
            font-weight: 600;
            color: #fff !important;
            text-decoration: none !important;
            border-radius: 4px;
            white-space: nowrap;
            box-sizing: border-box;
        }

        .btn-action i { font-size: 10px; }
        .btn-detail { background-color: #6c757d; }
        .btn-ubah { background-color: #28a745; }
        .btn-hapus { background-color: #dc3545; }
        .btn-action:hover { opacity: 0.85; color: #fff !important; }
        .card-body { min-width: 0; }

        @media (max-width: 1200px) {
            .table-mahasiswa th, .table-mahasiswa td { padding: 7px 4px; font-size: 12px; }
            .btn-action { font-size: 9px; gap: 2px; }
            .btn-action i { font-size: 9px; }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <!-- Navbar -->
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

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="index.php" class="brand-link text-center">
            <span class="brand-text font-weight-bold">CRUD PHP</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
                <div class="image">
                    <img src="assets/img/foto.jpeg" class="img-circle elevation-2" alt="User Image" style="width: 35px; height: 35px; object-fit: cover;">
                </div>
                <div class="info">
                    <a href="#" class="d-block" style="white-space: normal; line-height: 1.2;">Celsi Rahmah</a>
                </div>
            </div>

            <!-- Menu Sidebar -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-header">DAFTAR MENU</li>
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Data Barang</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="mahasiswa.php" class="nav-link active">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Data Mahasiswa</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="crud-modal.php" class="nav-link">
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
        <div class="content-header border-bottom mb-3">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                            <i class="fas fa-users"></i> Data Mahasiswa
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="#">Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                Data Mahasiswa
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <!-- Card Header -->
                    <div class="card-header">
                        <h3 class="card-title">Tabel Data Mahasiswa</h3>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">

                        <!-- Tombol Tambah dan Download -->
                        <div class="mb-3">
                            <a href="tambah-mahasiswa.php" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Tambah
                            </a>
                            <a href="download-excel-siswa.php" class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel"></i> Download Excel
                            </a>
                            <a href="download-pdf-siswa.php" class="btn btn-danger btn-sm">
                                <i class="fas fa-file-pdf"></i> Download PDF
                            </a>
                        </div>

                        <!-- Tabel Data dengan ID "tabelMahasiswa" -->
                        <div class="area-tabel">
                            <table id="tabelMahasiswa" class="table table-bordered table-hover table-mahasiswa">
                                <colgroup>
                                    <col class="kolom-no">
                                    <col class="kolom-nama">
                                    <col class="kolom-jurusan">
                                    <col class="kolom-jk">
                                    <col class="kolom-telepon">
                                    <col class="kolom-alamat">
                                    <col class="kolom-email">
                                    <col class="kolom-foto">
                                    <col class="kolom-aksi">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Jurusan</th>
                                        <th>JK</th>
                                        <th>Telepon</th>
                                        <th>Alamat</th>
                                        <th>Email</th>
                                        <th>Foto</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($data = mysqli_fetch_assoc($query_tampil)) {
                                    ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $no++; ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($data['nama']); ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($data['prodi']); ?>
                                        </td>
                                        <td class="text-center">
                                            <?= htmlspecialchars($data['jk']); ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($data['telepon']); ?>
                                        </td>
                                        <td>
                                            <?= $data['alamat']; ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($data['email']); ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($data['foto'])) : ?>
                                                <img src="assets/img/<?= htmlspecialchars($data['foto']); ?>" alt="Foto Mahasiswa" class="foto-mahasiswa">
                                            <?php else : ?>
                                                <span>-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="kolom-aksi">
                                            <div class="aksi-wrapper">
                                                <a href="detail-mahasiswa.php?id_mahasiswa=<?= $data['id_mahasiswa']; ?>" class="btn-action btn-detail" title="Detail">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                                <a href="ubah-mahasiswa.php?id_mahasiswa=<?= $data['id_mahasiswa']; ?>" class="btn-action btn-ubah" title="Ubah">
                                                    <i class="fas fa-edit"></i> Ubah
                                                </a>
                                                <a href="hapus-mahasiswa.php?id_mahasiswa=<?= $data['id_mahasiswa']; ?>" class="btn-action btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <strong>Copyright &copy; 2026 AdminLTE 3.</strong> All rights reserved.
    </footer>
</div>

<!-- REQUIRED SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables & Plugins JS -->
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

<!-- AdminLTE -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- Script Inisialisasi DataTables -->
<script>
  $(document).ready(function () {
    $('#tabelMahasiswa').DataTable({
      "responsive": true,
      "lengthChange": true,
      "autoWidth": false,
    });
  });
</script>

</body>
</html>