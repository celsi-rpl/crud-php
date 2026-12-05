
<?php

session_start();

require_once 'config/app.php';

// Jika sudah login
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = false;

// Proses login
if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Cari username
    $stmt = mysqli_prepare(
        $db,
        "SELECT * FROM akun WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    // Cek username
    if (mysqli_num_rows($result) == 1) {

        $akun = mysqli_fetch_assoc($result);

        // Cek password terenkripsi
        $loginBerhasil = password_verify(
            $password,
            $akun['password']
        );

        // Jika password masih teks biasa
        if (
            !$loginBerhasil &&
            hash_equals($akun['password'], $password)
        ) {

            // Enkripsi password lama
            $passwordBaru = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Simpan password baru
            $update = mysqli_prepare(
                $db,
                "UPDATE akun SET password = ? WHERE id_akun = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "si",
                $passwordBaru,
                $akun['id_akun']
            );

            mysqli_stmt_execute($update);
            mysqli_stmt_close($update);

            $loginBerhasil = true;
        }

        // Jika login berhasil
        if ($loginBerhasil) {

            session_regenerate_id(true);

            $_SESSION['login'] = true;
$_SESSION['id_akun'] = $akun['id_akun'];
$_SESSION['nama'] = $akun['nama'];
$_SESSION['username'] = $akun['username'];
$_SESSION['email'] = $akun['email'];
$_SESSION['level'] = $akun['level'];
$_SESSION['foto'] = $akun['foto']; // <--- Pastikan baris ini ada di file login.php
            header("Location: index.php");
            exit;
        }
    }

    // Jika login gagal
    $error = true;

}

?>


<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <title>Admin Login</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="assets/css/signin.css" rel="stylesheet">

</head>

<body class="text-center">

<main class="form-signin">

    <form action="" method="POST">

    <!-- LOGO B -->
    <img src="assets/img/bootstrap-logo.svg"
         alt="Logo B"
         class="logo-b">

        <h1 class="h3 mb-3 fw-normal">
            Admin Login
        </h1>

        <?php if ($error) : ?>

            <div class="alert alert-danger">
                Username atau Password Salah!
            </div>

        <?php endif; ?>

        <div class="form-floating mb-3">

            <input type="text"
                name="username"
                class="form-control"
                id="floatingInput"
                placeholder="Username"
                required>

            <label for="floatingInput">
                Username
            </label>

        </div>

        <div class="form-floating mb-3">

            <input type="password"
                name="password"
                class="form-control"
                id="floatingPassword"
                placeholder="Password"
                required>

            <label for="floatingPassword">
                Password
            </label>

        </div>

        <button
            class="w-100 btn btn-lg btn-primary"
            type="submit"
            name="login">

            Login

        </button>

        <p class="mt-5 mb-3 text-muted">
            &copy; 2026
        </p>

    </form>

</main>

</body>
</html>
