<?php
include_once "koneksi.php";

$sql = "SELECT p.*, k.nama_kategori 
        FROM produk p 
        LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
        ORDER BY p.tanggal_ditambahkan DESC";

$result = mysqli_query($koneksi, $sql);

$data = array();
while($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

$response = array(
    'success' => true,
    'results' => $data
);

header('Content-Type: application/json');
echo json_encode($response);
?>
