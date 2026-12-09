
<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2) {
    echo "<script>
        alert('Anda tidak memiliki hak akses!');
        document.location.href = 'mahasiswa.php';
    </script>";
    exit;
}

// Proteksi halaman agar harus login terlebih dahulu
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Silakan login terlebih dahulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$title = 'Daftar Barang';

// Nama tabel database
$tabel = "`data barang`";

// --- PAGINATION SETUP ---
$batas = 5;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;

if ($halaman < 1) {
    $halaman = 1;
}

$halaman_awal = ($halaman - 1) * $batas;

// --- FILTER DATA BERDASARKAN TANGGAL ---
if (isset($_POST['filter'])) {
    $tgl_awal = $_POST['tgl_awal'];
    $tgl_akhir = $_POST['tgl_akhir'];

    header("Location: ?halaman=1&tgl_awal=" . urlencode($tgl_awal) . "&tgl_akhir=" . urlencode($tgl_akhir) . "&filter_submit=1");
    exit;
}

if (isset($_GET['filter_submit']) && isset($_GET['tgl_awal'], $_GET['tgl_akhir'])) {

    $tgl_awal = mysqli_real_escape_string($koneksi, $_GET['tgl_awal']) . " 00:00:00";
    $tgl_akhir = mysqli_real_escape_string($koneksi, $_GET['tgl_akhir']) . " 23:59:59";

    $query_jumlah = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) as total FROM $tabel WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'"
    );

    $d_jumlah = mysqli_fetch_assoc($query_jumlah);
    $total_data = $d_jumlah['total'];
    $total_halaman = ceil($total_data / $batas);

    $query_tampil = mysqli_query(
        $koneksi,
        "SELECT * FROM $tabel WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY id_barang DESC LIMIT $halaman_awal, $batas"
    );

} else {

    $query_jumlah = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) as total FROM $tabel"
    );

    $d_jumlah = mysqli_fetch_assoc($query_jumlah);
    $total_data = $d_jumlah['total'];
    $total_halaman = ceil($total_data / $batas);

    $query_tampil = mysqli_query(
        $koneksi,
        "SELECT * FROM $tabel ORDER BY id_barang DESC LIMIT $halaman_awal, $batas"
    );
}

// Cek query
if (!$query_tampil) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Data Barang</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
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

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php" class="brand-link text-center">
      <span class="brand-text font-weight-bold">CRUD PHP</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
        <div class="image">
          <img src="assets/img/foto.jpeg" class="img-circle elevation-2"
               alt="User Image" style="width: 35px; height: 35px; object-fit: cover;">
        </div>
        <div class="info">
          <a href="#" class="d-block" style="white-space: normal; line-height: 1.2;">
            Celsi Rahmah
          </a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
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

    <div class="content-header border-bottom mb-3">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">
              <i class="fas fa-list"></i> Data Barang
            </h1>
          </div>

          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Data Barang</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <section class="content">
      <div class="container-fluid">

        <?php
        // Statistik barang
        $q_barang = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM $tabel");
        $d_barang = mysqli_fetch_assoc($q_barang);

        $q_stok = mysqli_query($koneksi, "SELECT SUM(jumlah) as total_stok FROM $tabel");
        $d_stok = mysqli_fetch_assoc($q_stok);

        $q_barcode = mysqli_query($koneksi, "SELECT COUNT(barcode) as total_barcode FROM $tabel");
        $d_barcode = mysqli_fetch_assoc($q_barcode);

        $q_nilai = mysqli_query($koneksi, "SELECT SUM(jumlah * harga) as total_nilai FROM $tabel");
        $d_nilai = mysqli_fetch_assoc($q_nilai);
        ?>

        <!-- Statistik -->
        <div class="row">

          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?= $d_barang['total']; ?></h3>
                <p>Data Barang</p>
              </div>
              <div class="icon"><i class="fas fa-box"></i></div>
              <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?= $d_stok['total_stok'] ?? 0; ?></h3>
                <p>Total Stok</p>
              </div>
              <div class="icon"><i class="fas fa-warehouse"></i></div>
              <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?= $d_barcode['total_barcode']; ?></h3>
                <p>Barcode Barang</p>
              </div>
              <div class="icon"><i class="fas fa-barcode"></i></div>
              <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3 style="font-size: 24px; font-weight: bold; margin-top: 5px;">
                  Rp. <?= number_format($d_nilai['total_nilai'] ?? 0, 0, ',', '.'); ?>
                </h3>
                <p>Total Nilai Stok (Rp)</p>
              </div>
              <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
              <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>

        </div>

        <!-- Tabel Data Barang -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Tabel Data Barang</h3>
          </div>

          <div class="card-body">

            <a href="tambah-barang.php" class="btn btn-primary btn-sm mb-2">
              <i class="fas fa-plus"></i> Tambah Barang
            </a>

            <button type="button" class="btn btn-success btn-sm mb-2 ml-1"
                    data-toggle="modal" data-target="#modalFilter">
              <i class="fas fa-search"></i> Filter Data
            </button>

            <table id="example2" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Jumlah</th>
                  <th>Harga</th>
                  <th>Barcode</th>
                  <th>Tanggal</th>
                  <th>Aksi</th>
                </tr>
              </thead>

              <tbody>
                <?php
                $no = $halaman_awal + 1;

                while ($data = mysqli_fetch_assoc($query_tampil)) {
                ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($data['nama']); ?></td>
                    <td><?= $data['jumlah']; ?></td>
                    <td>Rp. <?= number_format($data['harga'], 0, ',', '.'); ?></td>

                    <td class="text-center">
                      <?php if (!empty($data['barcode'])) : ?>
                        <svg class="barcode-item"
                             data-value="<?= htmlspecialchars($data['barcode']); ?>"></svg>
                        <div style="font-size: 12px; font-weight: bold;">
                          <?= htmlspecialchars($data['barcode']); ?>
                        </div>
                      <?php else : ?>
                        <span class="text-danger">Kosong</span>
                      <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($data['tanggal']); ?></td>

                    <td class="text-center">
                      <div class="d-flex justify-content-center">
                        <a href="ubah-barang.php?id_barang=<?= $data['id_barang']; ?>"
                           class="btn btn-success btn-sm mr-1">
                          <i class="fas fa-edit"></i> Ubah
                        </a>

                        <a href="hapus-barang.php?id_barang=<?= $data['id_barang']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                          <i class="fas fa-trash"></i> Hapus
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>

            <!-- Pagination -->
            <div class="row mt-3">
              <div class="col-sm-12 col-md-5">
                <div class="dataTables_info">
                  Menampilkan halaman <?= $halaman; ?> dari
                  <?= $total_halaman == 0 ? 1 : $total_halaman; ?> total halaman
                </div>
              </div>

              <div class="col-sm-12 col-md-7">
                <ul class="pagination justify-content-end m-0">

                  <?php
                  $filter_url = '';

                  if (isset($_GET['filter_submit'])) {
                      $filter_url = '&tgl_awal=' . urlencode($_GET['tgl_awal']) .
                                    '&tgl_akhir=' . urlencode($_GET['tgl_akhir']) .
                                    '&filter_submit=1';
                  }
                  ?>

                  <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?halaman=<?= max(1, $halaman - 1); ?><?= $filter_url; ?>">«</a>
                  </li>

                  <?php for ($x = 1; $x <= $total_halaman; $x++) { ?>
                    <li class="page-item <?= ($halaman == $x) ? 'active' : ''; ?>">
                      <a class="page-link" href="?halaman=<?= $x; ?><?= $filter_url; ?>">
                        <?= $x; ?>
                      </a>
                    </li>
                  <?php } ?>

                  <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?halaman=<?= min(max(1, $total_halaman), $halaman + 1); ?><?= $filter_url; ?>">»</a>
                  </li>

                </ul>
              </div>
            </div>

          </div>
        </div>

      </div>
    </section>
  </div>

  <footer class="main-footer">
    <strong>Copyright &copy; 2026 AdminLTE 3.</strong>
    All rights reserved.
  </footer>

</div>

<!-- Modal Filter -->
<div class="modal fade" id="modalFilter" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">
          <i class="fas fa-search"></i> Filter Data
        </h5>

        <button type="button" class="close text-white" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>

      <form action="" method="post">
        <div class="modal-body">

          <div class="form-group">
            <label for="tgl_awal">Tanggal Awal</label>
            <input type="date" name="tgl_awal" id="tgl_awal"
                   class="form-control" required>
          </div>

          <div class="form-group">
            <label for="tgl_akhir">Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" id="tgl_akhir"
                   class="form-control" required>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
            Batal
          </button>

          <button type="submit" class="btn btn-success btn-sm" name="filter">
            Submit
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- JSBarcode -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".barcode-item").forEach(function(barcode) {
        JsBarcode(barcode, barcode.getAttribute("data-value"), {
            format: "CODE128",
            width: 1.5,
            height: 35,
            displayValue: false
        });
    });
});
</script>

</body>
</html>
