<?php

define('BASE_URL', '/motoparts/');

function url($path = '')
{
    return BASE_URL . ltrim($path, '/');
}

function redirect($path = '')
{
    header('Location: ' . url($path));
    exit;
}

function rupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}