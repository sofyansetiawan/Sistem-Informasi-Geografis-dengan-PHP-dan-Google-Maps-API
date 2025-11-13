<?php 
$title = "Keranjang Belanja";
include_once "header.php";
include_once "koneksi.php";

$session_id = session_id();

// Proses hapus item
if(isset($_GET['hapus'])) {
    $id_keranjang = intval($_GET['hapus']);
    $sql_hapus = "DELETE FROM keranjang WHERE id_keranjang = $id_keranjang AND session_id = '$session_id'";
    mysqli_query($koneksi, $sql_hapus);
    $_SESSION['success'] = "Item berhasil dihapus dari keranjang!";
    header("Location: keranjang.php");
    exit;
}

// Proses update jumlah
if(isset($_POST['update_cart'])) {
    foreach($_POST['jumlah'] as $id_keranjang => $jumlah) {
        $id_keranjang = intval($id_keranjang);
        $jumlah = intval($jumlah);
        if($jumlah > 0) {
            $sql_update = "UPDATE keranjang SET jumlah = $jumlah 
                          WHERE id_keranjang = $id_keranjang AND session_id = '$session_id'";
            mysqli_query($koneksi, $sql_update);
        }
    }
    $_SESSION['success'] = "Keranjang berhasil diupdate!";
    header("Location: keranjang.php");
    exit;
}

// Ambil data keranjang
$sql = "SELECT k.*, p.nama_produk, p.harga, p.stok, p.gambar, 
        (k.jumlah * p.harga) as subtotal
        FROM keranjang k
        JOIN produk p ON k.id_produk = p.id_produk
        WHERE k.session_id = '$session_id'
        ORDER BY k.tanggal_ditambahkan DESC";

$result = mysqli_query($koneksi, $sql);
$total_harga = 0;
?>

<div class="row">
    <div class="col-md-12">
        
        <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
        <?php endif; ?>

        <div class="panel panel-primary panel-dashboard">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <strong><i class="fa fa-shopping-cart"></i> <?php echo $title ?></strong>
                </h2>
            </div>
            <div class="panel-body">
                
                <?php if(mysqli_num_rows($result) > 0): ?>
                
                <form method="POST" action="">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="info">
                                    <th width="10%">Gambar</th>
                                    <th width="30%">Nama Produk</th>
                                    <th width="15%">Harga</th>
                                    <th width="15%">Jumlah</th>
                                    <th width="15%">Subtotal</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($item = mysqli_fetch_assoc($result)): 
                                    $total_harga += $item['subtotal'];
                                ?>
                                <tr>
                                    <td class="text-center">
                                        <img src="img/<?php echo $item['gambar']; ?>" 
                                             alt="<?php echo $item['nama_produk']; ?>"
                                             style="width: 60px; height: 60px; object-fit: cover;"
                                             onerror="this.src='img/default.jpg'">
                                    </td>
                                    <td>
                                        <strong><?php echo $item['nama_produk']; ?></strong>
                                        <br>
                                        <small class="text-muted">Stok: <?php echo $item['stok']; ?></small>
                                    </td>
                                    <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <input type="number" 
                                               name="jumlah[<?php echo $item['id_keranjang']; ?>]" 
                                               value="<?php echo $item['jumlah']; ?>"
                                               min="1" 
                                               max="<?php echo $item['stok']; ?>"
                                               class="form-control"
                                               style="width: 80px;">
                                    </td>
                                    <td>
                                        <strong>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></strong>
                                    </td>
                                    <td class="text-center">
                                        <a href="keranjang.php?hapus=<?php echo $item['id_keranjang']; ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Hapus item ini dari keranjang?')">
                                            <i class="fa fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr class="success">
                                    <td colspan="4" class="text-right">
                                        <h4><strong>Total Harga:</strong></h4>
                                    </td>
                                    <td colspan="2">
                                        <h4><strong>Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></strong></h4>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <a href="produk.php" class="btn btn-default btn-lg">
                                <i class="fa fa-arrow-left"></i> Lanjut Belanja
                            </a>
                        </div>
                        <div class="col-md-6 text-right">
                            <button type="submit" name="update_cart" class="btn btn-info btn-lg">
                                <i class="fa fa-refresh"></i> Update Keranjang
                            </button>
                            <a href="checkout.php" class="btn btn-success btn-lg">
                                <i class="fa fa-check"></i> Checkout
                            </a>
                        </div>
                    </div>
                </form>

                <?php else: ?>
                
                <div class="alert alert-warning text-center">
                    <h4><i class="fa fa-shopping-cart"></i> Keranjang belanja Anda kosong!</h4>
                    <p>Silakan pilih produk yang ingin Anda beli.</p>
                    <a href="produk.php" class="btn btn-primary btn-lg">
                        <i class="fa fa-shopping-bag"></i> Mulai Belanja
                    </a>
                </div>

                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>
