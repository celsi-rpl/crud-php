
<?php
session_start();

// PROTEKSI LOGIN
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Login terlebih dahulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// KONEKSI DATABASE
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");
$db = $koneksi;

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$title = 'Daftar Akun';
$id_login = $_SESSION['id_akun'] ?? 0;
$level_login = $_SESSION['level'] ?? 0;

// FUNGSI UPLOAD FOTO
function upload_foto_akun($file)
{
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $tipe = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($tipe[$mime]) || $file['size'] > 3 * 1024 * 1024) {
        return false;
    }

    $folder = __DIR__ . '/assets/img/';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $nama_foto = 'akun_' . uniqid() . '.' . $tipe[$mime];

    if (move_uploaded_file($file['tmp_name'], $folder . $nama_foto)) {
        return $nama_foto;
    }

    return false;
}

// PROSES TAMBAH AKUN
if (isset($_POST['tambah'])) {

    if ($level_login != 1) {
        die('Anda tidak memiliki hak akses!');
    }

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level = (int) $_POST['level'];

    $foto = upload_foto_akun($_FILES['foto'] ?? null);

    if ($foto === false) {
        echo "<script>
            alert('Foto gagal diunggah! Gunakan JPG, PNG, atau WEBP maksimal 3 MB.');
            history.back();
        </script>";
        exit;
    }

    $stmt = mysqli_prepare(
        $db,
        "INSERT INTO akun (nama, username, email, password, level, foto)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssis",
        $nama,
        $username,
        $email,
        $password,
        $level,
        $foto
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Data akun berhasil ditambahkan!');
            document.location.href = 'crud-modal.php';
        </script>";
        exit;
    } else {
        echo "Gagal menambahkan akun: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

// PROSES UBAH AKUN
if (isset($_POST['ubah'])) {

    $id_akun = (int) $_POST['id_akun'];

    if ($level_login != 1 && $id_akun != $id_login) {
        die('Anda tidak memiliki hak akses!');
    }

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $level = (int) $_POST['level'];

    // Ambil foto lama
    $stmt = mysqli_prepare($db, "SELECT foto FROM akun WHERE id_akun = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_akun);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $data_foto = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if (!$data_foto) {
        die('Data akun tidak ditemukan!');
    }

    $foto = $data_foto['foto'];

    // Upload foto baru jika dipilih
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

        $foto_baru = upload_foto_akun($_FILES['foto']);

        if ($foto_baru === false) {
            echo "<script>
                alert('Foto gagal diunggah!');
                history.back();
            </script>";
            exit;
        }

        // Hapus foto lama
        if (!empty($foto) && file_exists(__DIR__ . '/assets/img/' . $foto)) {
            unlink(__DIR__ . '/assets/img/' . $foto);
        }

        $foto = $foto_baru;
    }

    // Jika password diubah
    if (!empty($_POST['password'])) {

        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $db,
            "UPDATE akun SET nama=?, username=?, email=?, password=?, level=?, foto=? WHERE id_akun=?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssssisi",
            $nama,
            $username,
            $email,
            $password,
            $level,
            $foto,
            $id_akun
        );

    } else {

        $stmt = mysqli_prepare(
            $db,
            "UPDATE akun SET nama=?, username=?, email=?, level=?, foto=? WHERE id_akun=?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssisi",
            $nama,
            $username,
            $email,
            $level,
            $foto,
            $id_akun
        );
    }

    if (mysqli_stmt_execute($stmt)) {

        if ($id_akun == $id_login) {
            $_SESSION['nama'] = $nama;
            $_SESSION['foto'] = $foto;
        }

        echo "<script>
            alert('Data akun berhasil diubah!');
            document.location.href = 'crud-modal.php';
        </script>";
        exit;

    } else {
        echo "Gagal mengubah akun: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

// PROSES HAPUS AKUN
if (isset($_GET['hapus'])) {

    if ($level_login != 1) {
        die('Anda tidak memiliki hak akses!');
    }

    $id_hapus = (int) $_GET['hapus'];

    if ($id_hapus == $id_login) {
        echo "<script>
            alert('Akun yang sedang digunakan tidak bisa dihapus!');
            document.location.href = 'crud-modal.php';
        </script>";
        exit;
    }

    $stmt = mysqli_prepare($db, "SELECT foto FROM akun WHERE id_akun = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_hapus);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $data_foto = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if ($data_foto) {

        $stmt = mysqli_prepare($db, "DELETE FROM akun WHERE id_akun = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_hapus);

        if (mysqli_stmt_execute($stmt)) {

            if (!empty($data_foto['foto']) &&
                file_exists(__DIR__ . '/assets/img/' . $data_foto['foto'])) {
                unlink(__DIR__ . '/assets/img/' . $data_foto['foto']);
            }

            echo "<script>
                alert('Akun berhasil dihapus!');
                document.location.href = 'crud-modal.php';
            </script>";
            exit;

        } else {
            echo "Gagal menghapus akun: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}

// AMBIL DATA AKUN
if ($level_login == 1) {

    $result = mysqli_query($db, "SELECT * FROM akun ORDER BY id_akun ASC");

} else {

    $stmt = mysqli_prepare(
        $db,
        "SELECT * FROM akun WHERE id_akun = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id_login);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
}

$data_tampil = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data_tampil[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>AdminLTE 3 | Data Akun</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <!-- NAVBAR -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars"></i>
                </a>
            </li>

            <li class="nav-item">
                <a href="index.php" class="nav-link">Home</a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">Contact</a>
            </li>

        </ul>

    </nav>

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="index.php" class="brand-link text-center">
            <span class="brand-text font-weight-bold">CRUD PHP</span>
        </a>

        <div class="sidebar">

            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">

                <div class="image">
                    <img src="assets/img/foto.jpeg"
                         class="img-circle elevation-2"
                         style="width:35px;height:35px;object-fit:cover;"
                         alt="User Image">
                </div>

                <div class="info">
                    <a href="#" class="d-block">
                        <?= htmlspecialchars($_SESSION['nama'] ?? 'Pengguna'); ?>
                    </a>
                </div>

            </div>

            <nav class="mt-2">

                <ul class="nav nav-pills nav-sidebar flex-column">

                    <li class="nav-header">DAFTAR MENU</li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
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
                        <a href="crud-modal.php" class="nav-link active">
                            <i class="nav-icon fas fa-user-cog"></i>
                            <p>Data Akun</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="logout.php" class="nav-link"
                           onclick="return confirm('Yakin ingin keluar?');">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </aside>

    <!-- CONTENT -->
    <div class="content-wrapper">

        <div class="content-header border-bottom mb-3">

            <div class="container-fluid">

                <div class="row mb-2">

                    <div class="col-sm-6">
                        <h1 class="m-0">
                            <i class="fas fa-user-cog"></i> Data Akun
                        </h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="index.php">Home</a>
                            </li>
                            <li class="breadcrumb-item active">Data Akun</li>
                        </ol>
                    </div>

                </div>

            </div>

        </div>

        <!-- TABEL DATA AKUN -->
        <section class="content">

            <div class="container-fluid">

                <div class="card">

                    <div class="card-header bg-white">
                        <h3 class="card-title font-weight-bold">
                            Tabel Data Akun
                        </h3>
                    </div>

                    <div class="card-body">

                        <?php if ($level_login == 1) : ?>

                            <button type="button"
                                    class="btn btn-primary btn-sm mb-3"
                                    data-toggle="modal"
                                    data-target="#ModalTambah">

                                <i class="fas fa-plus"></i> Tambah Akun

                            </button>

                        <?php endif; ?>

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover">

                                <thead>
                                    <tr>
                                        <th>NO</th>
                                        <th>NAMA</th>
                                        <th>USERNAME</th>
                                        <th>EMAIL</th>
                                        <th>PASSWORD</th>
                                        <th>LEVEL</th>
                                        <th>AKSI</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php $no = 1; ?>

                                    <?php foreach ($data_tampil as $akun) : ?>

                                        <tr>

                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= htmlspecialchars($akun['nama']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($akun['username']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($akun['email']); ?>
                                            </td>

                                            <td>Password terenkripsi</td>

                                            <td>
                                                <?php
                                                if ($akun['level'] == 1) {
                                                    echo 'Admin';
                                                } elseif ($akun['level'] == 2) {
                                                    echo 'Operator Barang';
                                                } else {
                                                    echo 'Operator Mahasiswa';
                                                }
                                                ?>
                                            </td>

                                            <td class="text-center">

                                                <button type="button"
                                                        class="btn btn-success btn-sm mb-1"
                                                        data-toggle="modal"
                                                        data-target="#modalUbah<?= $akun['id_akun']; ?>">

                                                    <i class="fas fa-edit"></i> Ubah

                                                </button>

                                                <?php if ($level_login == 1) : ?>

                                                    <button type="button"
                                                            class="btn btn-danger btn-sm mb-1"
                                                            data-toggle="modal"
                                                            data-target="#modalHapus<?= $akun['id_akun']; ?>">

                                                        <i class="fas fa-trash"></i> Hapus

                                                    </button>

                                                <?php endif; ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                    <?php if (empty($data_tampil)) : ?>
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                Belum ada data akun.
                                            </td>
                                        </tr>
                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </div>

    <!-- FOOTER -->
    <footer class="main-footer">
        <strong>Copyright &copy; 2026 AdminLTE 3.</strong>
        All rights reserved.
    </footer>

</div>

<!-- MODAL TAMBAH AKUN -->
<?php if ($level_login == 1) : ?>

<div class="modal fade" id="ModalTambah">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-user-plus"></i> Tambah Akun
                </h5>

                <button type="button" class="close" data-dismiss="modal">
                    &times;
                </button>
            </div>

            <form method="post" enctype="multipart/form-data">

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" minlength="6" required>
                    </div>

                    <div class="form-group">
                        <label>Foto Profil</label>
                        <input type="file" name="foto" class="form-control"
                               accept="image/jpeg,image/png,image/webp" required>
                        <small class="text-muted">JPG, PNG, WEBP maksimal 3 MB.</small>
                    </div>

                    <div class="form-group">
                        <label>Level</label>

                        <select name="level" class="form-control" required>
                            <option value="">-- Pilih Level --</option>
                            <option value="1">Admin</option>
                            <option value="2">Operator Barang</option>
                            <option value="3">Operator Mahasiswa</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary btn-sm"
                            data-dismiss="modal">
                        Kembali
                    </button>

                    <button type="submit" name="tambah"
                            class="btn btn-primary btn-sm">
                        Tambah
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php endif; ?>


<!-- MODAL UBAH AKUN -->
<?php foreach ($data_tampil as $akun) : ?>

<div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-user-edit"></i> Ubah Akun
                </h5>

                <button type="button" class="close" data-dismiss="modal">
                    &times;
                </button>

            </div>

            <form method="post" enctype="multipart/form-data">

                <div class="modal-body">

                    <input type="hidden" name="id_akun"
                           value="<?= $akun['id_akun']; ?>">

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control"
                               value="<?= htmlspecialchars($akun['nama']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control"
                               value="<?= htmlspecialchars($akun['username']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($akun['email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="form-control"
                               minlength="6"
                               placeholder="Kosongkan jika tidak diubah">
                    </div>

                    <div class="form-group">
                        <label>Ganti Foto Profil</label>
                        <input type="file" name="foto" class="form-control"
                               accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti foto.
                        </small>
                    </div>

                    <?php if ($level_login == 1) : ?>

                        <div class="form-group">

                            <label>Level</label>

                            <select name="level" class="form-control" required>

                                <option value="1" <?= $akun['level'] == 1 ? 'selected' : ''; ?>>
                                    Admin
                                </option>

                                <option value="2" <?= $akun['level'] == 2 ? 'selected' : ''; ?>>
                                    Operator Barang
                                </option>

                                <option value="3" <?= $akun['level'] == 3 ? 'selected' : ''; ?>>
                                    Operator Mahasiswa
                                </option>

                            </select>

                        </div>

                    <?php else : ?>

                        <input type="hidden" name="level"
                               value="<?= $akun['level']; ?>">

                    <?php endif; ?>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary btn-sm"
                            data-dismiss="modal">
                        Kembali
                    </button>

                    <button type="submit" name="ubah"
                            class="btn btn-success btn-sm">
                        Ubah
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php endforeach; ?>


<!-- MODAL HAPUS AKUN -->
<?php if ($level_login == 1) : ?>

    <?php foreach ($data_tampil as $akun) : ?>

        <?php if ($akun['id_akun'] != $id_login) : ?>

        <div class="modal fade" id="modalHapus<?= $akun['id_akun']; ?>">

            <div class="modal-dialog">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title text-danger font-weight-bold">
                            <i class="fas fa-trash"></i> Hapus Akun
                        </h5>

                        <button type="button" class="close" data-dismiss="modal">
                            &times;
                        </button>

                    </div>

                    <div class="modal-body">

                        Yakin ingin menghapus akun
                        <strong><?= htmlspecialchars($akun['nama']); ?></strong>?

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary btn-sm"
                                data-dismiss="modal">
                            Kembali
                        </button>

                        <a href="crud-modal.php?hapus=<?= $akun['id_akun']; ?>"
                           class="btn btn-danger btn-sm">
                            Hapus
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <?php endif; ?>

    <?php endforeach; ?>

<?php endif; ?>


<!-- SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
