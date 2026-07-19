<?php
session_start();

if(!isset($_GET['id']) || !isset($_GET['aksi'])){
    header("Location: cart.php");
    exit;
}

$id = $_GET['id'];
$aksi = $_GET['aksi'];

if(isset($_SESSION['cart'][$id])){

    if($aksi=="plus"){

        $_SESSION['cart'][$id]['qty']++;

    }

    if($aksi=="minus"){

        $_SESSION['cart'][$id]['qty']--;

        if($_SESSION['cart'][$id]['qty']<=0){

            unset($_SESSION['cart'][$id]);

        }

    }

}

header("Location: cart.php");
exit;