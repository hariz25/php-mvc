<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helper.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>MotoParts</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<link rel="stylesheet" href="<?= url('assets/css/style.css'); ?>">

<style>

body{
    background:#f5f6fa;
    margin:0;
    padding:0;
    overflow-x:hidden;
}

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100%;
    background:#1e1e2d;
    color:#fff;
    z-index:999;
}

.sidebar .logo{
    text-align:center;
    padding:20px;
    font-size:22px;
    font-weight:bold;
    background:#d90429;
}

.sidebar a{
    display:block;
    color:#ddd;
    padding:14px 20px;
    text-decoration:none;
    transition:.3s;
}

.sidebar a:hover{
    background:#d90429;
    color:#fff;
}

.content{
    margin-left:250px;
    padding:20px;
}

.topbar{
    background:#fff;
    padding:15px 20px;
    border-radius:10px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.card{
    border:none;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

</style>

</head>

<body>