<?php
session_start();
include 'koneksi.php';

// PROSES LOGIN
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // sementara pakai hardcode dulu
    if ($username == "Muhammad Rizal" && $password == "170305") {
        $_SESSION['login'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #2609ce, #1e09d8);
            height: 100vh;
        }

        .login-card {
            width: 350px;
            border-radius: 10px;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card login-card p-4 text-center shadow">

    <!-- LOGO -->
    <img src="logo.png" width="80" class="mb-3 mx-auto">

    <h4 class="mb-3">Login Admin</h4>

    <!-- ERROR -->
    <?php if (isset($error)) { ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <form method="POST">
        <div class="text-start">
            <label>Username</label>
            <input type="text" name="username" class="form-control mb-2" required>

            <label>Password</label>
            <input type="password" name="password" class="form-control mb-3" required>
        </div>

        <button name="login" class="btn btn-success w-100 fw-bold">Login</button>
    </form>

</div>

</body>
</html>