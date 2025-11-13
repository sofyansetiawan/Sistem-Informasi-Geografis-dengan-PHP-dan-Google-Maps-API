<?php 
$title = "Detail Transaksi";
include_once "header.php";
include_once "koneksi.php";

$kode = isset($_GET['kode']) ? mysqli_real_escape_string($koneksi, $_GET['kode']) : '';

if(empty($kode)) {
    header("Location: produk.php");
    exit;
}

// Ambil data transaksi
$sql_transaksi = "SELECT * FROM transaksi WHERE kode_transaksi = '$kode'";
$result_transaksi = mysqli_query($koneksi, $sql_transaksi);
$transaksi = mysqli_fetch_assoc($result_transaksi);

if(!$transaksi) {
    header("Location: produk.php");
    exit;
}

// Ambil detail transaksi
$sql_detail = "SELECT * FROM detail_transaksi WHERE id_transaksi = {$transaksi['id_transaksi']}";
$result_detail = mysqli_query($koneksi, $sql_detail);
?>

<div class="row">
    <div class="col-md-12">
        
        <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <h4><i class="fa fa-check-circle"></i> Pesanan Berhasil!</h4>
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
        <?php endif; ?>

        <div class="panel panel-info panel-dashboard">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <strong><i class="fa fa-file-text"></i> Detail Transaksi</strong>
                </h2>
            </div>
            <div class="panel-body">
                
                <!-- Info Transaksi -->
                <div class="row">
                    <div class="col-md-6">
                        <h4><strong>Informasi Transaksi</strong></h4>
                        <table class="table">
                            <tr>
                                <td width="40%"><strong>Kode Transaksi</strong></td>
                                <td>: <?php echo $transaksi['kode_transaksi']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal</strong></td>
                                <td>: <?php echo date('d/m/Y H:i', strtotime($transaksi['tanggal_transaksi'])); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>: 
                                    <?php 
                                    $status_class = array(
                                        'pending' => 'warning',
                                        'proses' => 'info',
                                        'selesai' => 'success',
                                        'batal' => 'danger'
                                    );
                                    $status_text = array(
                                        'pending' => 'Menunggu Konfirmasi',
                                        'proses' => 'Sedang Diproses',
                                        'selesai' => 'Selesai',
                                        'batal' => 'Dibatalkan'
                                    );
                                    ?>
                                    <span class="label label-<?php echo $status_class[$transaksi['status']]; ?>">
                                        <?php echo $status_text[$transaksi['status']]; ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h4><strong>Data Pembeli</strong></h4>
                        <table class="table">
                            <tr>
                                <td width="40%"><strong>Nama</strong></td>
                                <td>: <?php echo $transaksi['nama_pembeli']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Email</strong></td>
                                <td>: <?php echo $transaksi['email']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>No. HP</strong></td>
                                <td>: <?php echo $transaksi['no_hp']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Alamat</strong></td>
                                <td>: <?php echo $transaksi['alamat']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <!-- Detail Produk -->
                <h4><strong>Detail Produk</strong></h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="info">
                                <th width="5%">No</th>
                                <th width="40%">Nama Produk</th>
                                <th width="20%">Harga</th>
                                <th width="15%">Jumlah</th>
                                <th width="20%">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($detail = mysqli_fetch_assoc($result_detail)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $detail['nama_produk']; ?></td>
                                <td>Rp <?php echo number_format($detail['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $detail['jumlah']; ?></td>
                                <td>Rp <?php echo number_format($detail['subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr class="success">
                                <td colspan="4" class="text-right">
                                    <h4><strong>Total Harga:</strong></h4>
                                </td>
                                <td>
                                    <h4><strong>Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></strong></h4>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="alert alert-info">
                    <h4><i class="fa fa-info-circle"></i> Informasi</h4>
                    <p>Terima kasih atas pesanan Anda! Kami akan segera menghubungi Anda untuk konfirmasi pembayaran dan pengiriman.</p>
                    <p>Simpan kode transaksi <strong><?php echo $transaksi['kode_transaksi']; ?></strong> untuk referensi Anda.</p>
                </div>

                <div class="text-center">
                    <a href="produk.php" class="btn btn-primary btn-lg">
                        <i class="fa fa-shopping-bag"></i> Belanja Lagi
                    </a>
                    <button onclick="window.print()" class="btn btn-default btn-lg">
                        <i class="fa fa-print"></i> Cetak
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>
