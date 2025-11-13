<?php
include_once "koneksi.php";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produk = intval($_POST['id_produk']);
    $jumlah = intval($_POST['jumlah']);
} else {
    $id_produk = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $jumlah = 1;
}

if($id_produk <= 0) {
    header("Location: produk.php");
    exit;
}

// Cek stok produk
$sql_produk = "SELECT stok FROM produk WHERE id_produk = $id_produk";
$result_produk = mysqli_query($koneksi, $sql_produk);
$produk = mysqli_fetch_assoc($result_produk);

if(!$produk || $produk['stok'] < $jumlah) {
    $_SESSION['error'] = "Stok produk tidak mencukupi!";
    header("Location: produk.php");
    exit;
}

$session_id = session_id();

// Cek apakah produk sudah ada di keranjang
$sql_cek = "SELECT * FROM keranjang WHERE session_id = '$session_id' AND id_produk = $id_produk";
$result_cek = mysqli_query($koneksi, $sql_cek);

if(mysqli_num_rows($result_cek) > 0) {
    // Update jumlah
    $sql_update = "UPDATE keranjang SET jumlah = jumlah + $jumlah 
                   WHERE session_id = '$session_id' AND id_produk = $id_produk";
    mysqli_query($koneksi, $sql_update);
} else {
    // Insert baru
    $sql_insert = "INSERT INTO keranjang (session_id, id_produk, jumlah) 
                   VALUES ('$session_id', $id_produk, $jumlah)";
    mysqli_query($koneksi, $sql_insert);
}

$_SESSION['success'] = "Produk berhasil ditambahkan ke keranjang!";
header("Location: keranjang.php");
exit;
?>
