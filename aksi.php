<?php
include 'koneksi.php';

$action = $_GET['action'];
$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($action == 'tambah' && $id) {
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }
    $_SESSION['keranjang'][] = $id;
    header("Location: index.php");
}

if ($action == 'hapus' && $id !== null) {
    if (($key = array_search($id, $_SESSION['keranjang'])) !== false) {
        unset($_SESSION['keranjang'][$key]);
    }
    header("Location: keranjang.php");
}

if ($action == 'update_porsi') {
    $_SESSION['porsi'] = $_POST['porsi'];
    header("Location: keranjang.php");
}
?>