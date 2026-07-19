<?php
session_start();
require 'config/database.php';

if(isset($_SESSION['login'])){
    header("Location: pages/dashboard/index.php");
    exit;
}

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        header("Location: pages/dashboard/index.php");
        exit;

    }else{
        $error="Username atau Password Salah!";
    }

}
?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Login MotoParts</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#111;

height:100vh;

display:flex;

justify-content:center;

align-items:center;

}

.card{

width:400px;

border-radius:15px;

}

</style>

</head>

<body>

<div class="card shadow">

<div class="card-body">

<h3 class="text-center mb-4">MotoParts Login</h3>

<?php if(isset($error)){ ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Username</label>

<input type="text" name="username" class="form-control" required>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password" name="password" class="form-control" required>

</div>

<button class="btn btn-danger w-100" name="login">

LOGIN

</button>

</form>

</div>

</div>

</body>

</html>