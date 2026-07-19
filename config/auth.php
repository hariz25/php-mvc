<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/helper.php';

if (!isset($_SESSION['login'])) {
    redirect('login.php');
}