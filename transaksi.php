<?php 
$title = "Daftar Transaksi";
include_once "header.php";
include_once "koneksi.php";

// Ambil data transaksi
$sql = "SELECT * FROM transaksi ORDER BY tanggal_transaksi DESC";
$result = mysqli_query($koneksi, $sql);
?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-primary panel-dashboard">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <strong><i class="fa fa-list"></i> <?php echo $title ?></strong>
                </h2>
            </div>
            <div class="panel-body">
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="info">
                                <th width="5%">No</th>
                                <th width="15%">Kode Transaksi</th>
                                <th width="20%">Nama Pembeli</th>
                                <th width="15%">No. HP</th>
                                <th width="15%">Total Harga</th>
                                <th width="10%">Status</th>
                                <th width="15%">Tanggal</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(mysqli_num_rows($result) > 0):
                                $no = 1;
                                while($transaksi = mysqli_fetch_assoc($result)): 
                                    $status_class = array(
                                        'pending' => 'warning',
                                        'proses' => 'info',
                                        'selesai' => 'success',
                                        'batal' => 'danger'
                                    );
                                    $status_text = array(
                                        'pending' => 'Pending',
                                        'proses' => 'Proses',
                                        'selesai' => 'Selesai',
                                        'batal' => 'Batal'
                                    );
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo $transaksi['kode_transaksi']; ?></strong></td>
                                <td><?php echo $transaksi['nama_pembeli']; ?></td>
                                <td><?php echo $transaksi['no_hp']; ?></td>
                                <td>Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="label label-<?php echo $status_class[$transaksi['status']]; ?>">
                                        <?php echo $status_text[$transaksi['status']]; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($transaksi['tanggal_transaksi'])); ?></td>
                                <td>
                                    <a href="transaksi_detail.php?kode=<?php echo $transaksi['kode_transaksi']; ?>" 
                                       class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <tr>
                                <td colspan="8" class="text-center">
                                    <div class="alert alert-warning">
                                        Belum ada transaksi
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>
