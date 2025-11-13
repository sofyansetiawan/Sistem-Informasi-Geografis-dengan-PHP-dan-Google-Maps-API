<?php 
$title = "Toko Online - Katalog Produk";
include_once "header.php";
include_once "koneksi.php";

// Ambil kategori untuk filter
$sql_kategori = "SELECT * FROM kategori_produk ORDER BY nama_kategori";
$result_kategori = mysqli_query($koneksi, $sql_kategori);

// Filter berdasarkan kategori
$filter_kategori = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

// Query produk
$sql = "SELECT p.*, k.nama_kategori 
        FROM produk p 
        LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
        WHERE 1=1";

if($filter_kategori > 0) {
    $sql .= " AND p.id_kategori = $filter_kategori";
}

if($search != '') {
    $sql .= " AND (p.nama_produk LIKE '%$search%' OR p.deskripsi LIKE '%$search%')";
}

$sql .= " ORDER BY p.tanggal_ditambahkan DESC";
$result = mysqli_query($koneksi, $sql);

// Hitung jumlah item di keranjang
$session_id = session_id();
$sql_cart = "SELECT SUM(jumlah) as total FROM keranjang WHERE session_id = '$session_id'";
$result_cart = mysqli_query($koneksi, $sql_cart);
$cart_count = 0;
if($row_cart = mysqli_fetch_assoc($result_cart)) {
    $cart_count = $row_cart['total'] ? $row_cart['total'] : 0;
}
?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-success panel-dashboard">
            <div class="panel-heading centered">
                <h2 class="panel-title"><strong> - <?php echo $title ?> - </strong></h2>
            </div>
            <div class="panel-body">
                
                <!-- Filter dan Search -->
                <div class="row margin-b-10">
                    <div class="col-md-6">
                        <form method="GET" action="" class="form-inline">
                            <div class="form-group">
                                <label>Kategori:</label>
                                <select name="kategori" class="form-control" onchange="this.form.submit()">
                                    <option value="0">Semua Kategori</option>
                                    <?php 
                                    mysqli_data_seek($result_kategori, 0);
                                    while($kat = mysqli_fetch_assoc($result_kategori)): 
                                    ?>
                                    <option value="<?php echo $kat['id_kategori']; ?>" 
                                        <?php echo ($filter_kategori == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                        <?php echo $kat['nama_kategori']; ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <form method="GET" action="" class="form-inline pull-right">
                            <div class="form-group">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Cari produk..." value="<?php echo $search; ?>">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search"></i> Cari
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <hr>

                <!-- Daftar Produk -->
                <div class="row">
                    <?php 
                    if(mysqli_num_rows($result) > 0):
                        while($produk = mysqli_fetch_assoc($result)): 
                    ?>
                    <div class="col-md-4 col-sm-6 margin-b-20">
                        <div class="panel panel-default">
                            <div class="panel-body">
                                <div class="text-center">
                                    <img src="img/<?php echo $produk['gambar']; ?>" 
                                         alt="<?php echo $produk['nama_produk']; ?>" 
                                         class="img-responsive" 
                                         style="height: 200px; width: 100%; object-fit: cover;"
                                         onerror="this.src='img/default.jpg'">
                                </div>
                                <h4 class="margin-t-10">
                                    <strong><?php echo $produk['nama_produk']; ?></strong>
                                </h4>
                                <p class="text-muted">
                                    <small><i class="fa fa-tag"></i> <?php echo $produk['nama_kategori']; ?></small>
                                </p>
                                <p><?php echo substr($produk['deskripsi'], 0, 80); ?>...</p>
                                <h4 class="text-success">
                                    <strong>Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></strong>
                                </h4>
                                <p class="text-muted">
                                    <small>Stok: <?php echo $produk['stok']; ?> unit</small>
                                </p>
                                <div class="btn-group btn-group-justified">
                                    <a href="detail_produk.php?id=<?php echo $produk['id_produk']; ?>" 
                                       class="btn btn-info">
                                        <i class="fa fa-eye"></i> Detail
                                    </a>
                                    <?php if($produk['stok'] > 0): ?>
                                    <a href="tambah_keranjang.php?id=<?php echo $produk['id_produk']; ?>" 
                                       class="btn btn-success">
                                        <i class="fa fa-shopping-cart"></i> Beli
                                    </a>
                                    <?php else: ?>
                                    <a href="#" class="btn btn-default disabled">
                                        <i class="fa fa-times"></i> Habis
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <div class="col-md-12">
                        <div class="alert alert-warning text-center">
                            <h4>Tidak ada produk ditemukan</h4>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>
