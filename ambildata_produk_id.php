<?php
include_once "koneksi.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT p.*, k.nama_kategori 
        FROM produk p 
        LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
        WHERE p.id_produk = $id";

$result = mysqli_query($koneksi, $sql);

if($row = mysqli_fetch_assoc($result)) {
    $response = array(
        'success' => true,
        'result' => $row
    );
} else {
    $response = array(
        'success' => false,
        'message' => 'Produk tidak ditemukan'
    );
}

header('Content-Type: application/json');
echo json_encode($response);
?>
