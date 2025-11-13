<?php 
$title = "Checkout - Konfirmasi Pesanan";
include_once "header.php";
include_once "koneksi.php";

$session_id = session_id();

// Cek apakah keranjang kosong
$sql_cek = "SELECT COUNT(*) as total FROM keranjang WHERE session_id = '$session_id'";
$result_cek = mysqli_query($koneksi, $sql_cek);
$cek = mysqli_fetch_assoc($result_cek);

if($cek['total'] == 0) {
    $_SESSION['error'] = "Keranjang belanja Anda kosong!";
    header("Location: keranjang.php");
    exit;
}

// Proses checkout
if(isset($_POST['checkout'])) {
    $nama_pembeli = mysqli_real_escape_string($koneksi, $_POST['nama_pembeli']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    
    // Generate kode transaksi
    $kode_transaksi = "TRX" . date('YmdHis') . rand(100, 999);
    
    // Hitung total harga
    $sql_total = "SELECT SUM(k.jumlah * p.harga) as total
                  FROM keranjang k
                  JOIN produk p ON k.id_produk = p.id_produk
                  WHERE k.session_id = '$session_id'";
    $result_total = mysqli_query($koneksi, $sql_total);
    $total = mysqli_fetch_assoc($result_total);
    $total_harga = $total['total'];
    
    // Insert transaksi
    $sql_transaksi = "INSERT INTO transaksi (kode_transaksi, nama_pembeli, email, no_hp, alamat, total_harga, status)
                      VALUES ('$kode_transaksi', '$nama_pembeli', '$email', '$no_hp', '$alamat', $total_harga, 'pending')";
    
    if(mysqli_query($koneksi, $sql_transaksi)) {
        $id_transaksi = mysqli_insert_id($koneksi);
        
        // Insert detail transaksi dan update stok
        $sql_keranjang = "SELECT k.*, p.nama_produk, p.harga, p.stok
                         FROM keranjang k
                         JOIN produk p ON k.id_produk = p.id_produk
                         WHERE k.session_id = '$session_id'";
        $result_keranjang = mysqli_query($koneksi, $sql_keranjang);
        
        $success = true;
        while($item = mysqli_fetch_assoc($result_keranjang)) {
            // Cek stok
            if($item['stok'] < $item['jumlah']) {
                $success = false;
                $_SESSION['error'] = "Stok produk " . $item['nama_produk'] . " tidak mencukupi!";
                break;
            }
            
            $subtotal = $item['jumlah'] * $item['harga'];
            
            // Insert detail
            $sql_detail = "INSERT INTO detail_transaksi (id_transaksi, id_produk, nama_produk, harga, jumlah, subtotal)
                          VALUES ($id_transaksi, {$item['id_produk']}, '{$item['nama_produk']}', {$item['harga']}, {$item['jumlah']}, $subtotal)";
            mysqli_query($koneksi, $sql_detail);
            
            // Update stok
            $sql_update_stok = "UPDATE produk SET stok = stok - {$item['jumlah']} WHERE id_produk = {$item['id_produk']}";
            mysqli_query($koneksi, $sql_update_stok);
        }
        
        if($success) {
            // Hapus keranjang
            $sql_hapus = "DELETE FROM keranjang WHERE session_id = '$session_id'";
            mysqli_query($koneksi, $sql_hapus);
            
            $_SESSION['success'] = "Pesanan berhasil dibuat! Kode transaksi: " . $kode_transaksi;
            header("Location: transaksi_detail.php?kode=" . $kode_transaksi);
            exit;
        } else {
            // Hapus transaksi jika gagal
            mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi = $id_transaksi");
            header("Location: checkout.php");
            exit;
        }
    }
}

// Ambil data keranjang
$sql = "SELECT k.*, p.nama_produk, p.harga, p.gambar, 
        (k.jumlah * p.harga) as subtotal
        FROM keranjang k
        JOIN produk p ON k.id_produk = p.id_produk
        WHERE k.session_id = '$session_id'";

$result = mysqli_query($koneksi, $sql);
$total_harga = 0;
?>

<div class="row">
    <div class="col-md-12">
        
        <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
        <?php endif; ?>

        <div class="panel panel-success panel-dashboard">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <strong><i class="fa fa-check-circle"></i> <?php echo $title ?></strong>
                </h2>
            </div>
            <div class="panel-body">
                
                <div class="row">
                    <!-- Form Data Pembeli -->
                    <div class="col-md-7">
                        <h4><strong>Data Pembeli</strong></h4>
                        <hr>
                        
                        <form method="POST" action="">
                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_pembeli" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>No. HP / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="no_hp" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="alamat" class="form-control" rows="4" required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <button type="submit" name="checkout" class="btn btn-success btn-lg btn-block">
                                    <i class="fa fa-check"></i> Konfirmasi Pesanan
                                </button>
                                <a href="keranjang.php" class="btn btn-default btn-lg btn-block">
                                    <i class="fa fa-arrow-left"></i> Kembali ke Keranjang
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Ringkasan Pesanan -->
                    <div class="col-md-5">
                        <h4><strong>Ringkasan Pesanan</strong></h4>
                        <hr>
                        
                        <div class="panel panel-default">
                            <div class="panel-body">
                                <?php 
                                mysqli_data_seek($result, 0);
                                while($item = mysqli_fetch_assoc($result)): 
                                    $total_harga += $item['subtotal'];
                                ?>
                                <div class="row margin-b-10">
                                    <div class="col-xs-8">
                                        <strong><?php echo $item['nama_produk']; ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo $item['jumlah']; ?> x 
                                            Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
                                        </small>
                                    </div>
                                    <div class="col-xs-4 text-right">
                                        <strong>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></strong>
                                    </div>
                                </div>
                                <hr class="margin-t-5 margin-b-5">
                                <?php endwhile; ?>
                                
                                <div class="row margin-t-10">
                                    <div class="col-xs-6">
                                        <h4><strong>Total:</strong></h4>
                                    </div>
                                    <div class="col-xs-6 text-right">
                                        <h4 class="text-success">
                                            <strong>Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></strong>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <small>
                                <i class="fa fa-info-circle"></i> 
                                Setelah konfirmasi, pesanan Anda akan diproses dan kami akan menghubungi Anda melalui nomor yang didaftarkan.
                            </small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>
