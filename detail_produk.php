<?php 
$title = "Detail Produk";
include_once "header.php";
include_once "koneksi.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT p.*, k.nama_kategori 
        FROM produk p 
        LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
        WHERE p.id_produk = $id";

$result = mysqli_query($koneksi, $sql);
$produk = mysqli_fetch_assoc($result);

if(!$produk) {
    header("Location: produk.php");
    exit;
}
?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-info panel-dashboard">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <strong> - <?php echo $produk['nama_produk']; ?> - </strong>
                </h2>
            </div>
            <div class="panel-body">
                
                <div class="row">
                    <!-- Gambar Produk -->
                    <div class="col-md-5">
                        <img src="img/<?php echo $produk['gambar']; ?>" 
                             alt="<?php echo $produk['nama_produk']; ?>" 
                             class="img-responsive img-thumbnail"
                             onerror="this.src='img/default.jpg'">
                    </div>

                    <!-- Detail Produk -->
                    <div class="col-md-7">
                        <h2><?php echo $produk['nama_produk']; ?></h2>
                        
                        <p class="text-muted">
                            <i class="fa fa-tag"></i> Kategori: 
                            <strong><?php echo $produk['nama_kategori']; ?></strong>
                        </p>

                        <hr>

                        <h3 class="text-success">
                            <strong>Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></strong>
                        </h3>

                        <p class="text-muted">
                            <i class="fa fa-cubes"></i> Stok tersedia: 
                            <strong><?php echo $produk['stok']; ?> unit</strong>
                        </p>

                        <hr>

                        <h4><strong>Deskripsi Produk:</strong></h4>
                        <p style="text-align: justify;">
                            <?php echo nl2br($produk['deskripsi']); ?>
                        </p>

                        <hr>

                        <!-- Form Beli -->
                        <?php if($produk['stok'] > 0): ?>
                        <form method="POST" action="tambah_keranjang.php" class="form-inline">
                            <input type="hidden" name="id_produk" value="<?php echo $produk['id_produk']; ?>">
                            
                            <div class="form-group">
                                <label>Jumlah:</label>
                                <input type="number" name="jumlah" class="form-control" 
                                       value="1" min="1" max="<?php echo $produk['stok']; ?>" 
                                       style="width: 100px;">
                            </div>
                            
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fa fa-shopping-cart"></i> Tambah ke Keranjang
                            </button>
                            
                            <a href="produk.php" class="btn btn-default btn-lg">
                                <i class="fa fa-arrow-left"></i> Kembali
                            </a>
                        </form>
                        <?php else: ?>
                        <div class="alert alert-danger">
                            <strong>Maaf, produk ini sedang habis!</strong>
                        </div>
                        <a href="produk.php" class="btn btn-default btn-lg">
                            <i class="fa fa-arrow-left"></i> Kembali ke Katalog
                        </a>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>
