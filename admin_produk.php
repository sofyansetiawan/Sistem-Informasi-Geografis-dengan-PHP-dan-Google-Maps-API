<?php 
$title = "Admin - Kelola Produk";
include_once "header.php";
include_once "koneksi.php";

// Proses tambah produk
if(isset($_POST['tambah'])) {
    $id_kategori = intval($_POST['id_kategori']);
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $gambar = 'default.jpg';
    
    $sql = "INSERT INTO produk (id_kategori, nama_produk, deskripsi, harga, stok, gambar)
            VALUES ($id_kategori, '$nama_produk', '$deskripsi', $harga, $stok, '$gambar')";
    
    if(mysqli_query($koneksi, $sql)) {
        $_SESSION['success'] = "Produk berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan produk!";
    }
    header("Location: admin_produk.php");
    exit;
}

// Proses edit produk
if(isset($_POST['edit'])) {
    $id_produk = intval($_POST['id_produk']);
    $id_kategori = intval($_POST['id_kategori']);
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);
    
    $sql = "UPDATE produk SET 
            id_kategori = $id_kategori,
            nama_produk = '$nama_produk',
            deskripsi = '$deskripsi',
            harga = $harga,
            stok = $stok
            WHERE id_produk = $id_produk";
    
    if(mysqli_query($koneksi, $sql)) {
        $_SESSION['success'] = "Produk berhasil diupdate!";
    } else {
        $_SESSION['error'] = "Gagal mengupdate produk!";
    }
    header("Location: admin_produk.php");
    exit;
}

// Proses hapus produk
if(isset($_GET['hapus'])) {
    $id_produk = intval($_GET['hapus']);
    $sql = "DELETE FROM produk WHERE id_produk = $id_produk";
    
    if(mysqli_query($koneksi, $sql)) {
        $_SESSION['success'] = "Produk berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus produk!";
    }
    header("Location: admin_produk.php");
    exit;
}

// Ambil data kategori
$sql_kategori = "SELECT * FROM kategori_produk ORDER BY nama_kategori";
$result_kategori = mysqli_query($koneksi, $sql_kategori);

// Ambil data produk
$sql_produk = "SELECT p.*, k.nama_kategori 
               FROM produk p 
               LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
               ORDER BY p.id_produk DESC";
$result_produk = mysqli_query($koneksi, $sql_produk);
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

        <div class="panel panel-warning panel-dashboard">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <strong><i class="fa fa-cogs"></i> <?php echo $title ?></strong>
                </h2>
            </div>
            <div class="panel-body">
                
                <!-- Tombol Tambah -->
                <button class="btn btn-primary btn-lg margin-b-10" data-toggle="modal" data-target="#modalTambah">
                    <i class="fa fa-plus"></i> Tambah Produk Baru
                </button>

                <!-- Tabel Produk -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="warning">
                                <th width="5%">No</th>
                                <th width="25%">Nama Produk</th>
                                <th width="15%">Kategori</th>
                                <th width="15%">Harga</th>
                                <th width="10%">Stok</th>
                                <th width="15%">Tanggal</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($produk = mysqli_fetch_assoc($result_produk)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $produk['nama_produk']; ?></td>
                                <td><?php echo $produk['nama_kategori']; ?></td>
                                <td>Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $produk['stok']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($produk['tanggal_ditambahkan'])); ?></td>
                                <td>
                                    <button class="btn btn-info btn-sm" 
                                            onclick="editProduk(<?php echo htmlspecialchars(json_encode($produk)); ?>)">
                                        <i class="fa fa-edit"></i> Edit
                                    </button>
                                    <a href="admin_produk.php?hapus=<?php echo $produk['id_produk']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Hapus produk ini?')">
                                        <i class="fa fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-plus"></i> Tambah Produk Baru</h4>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="id_kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php 
                            mysqli_data_seek($result_kategori, 0);
                            while($kat = mysqli_fetch_assoc($result_kategori)): 
                            ?>
                            <option value="<?php echo $kat['id_kategori']; ?>">
                                <?php echo $kat['nama_kategori']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga <span class="text-danger">*</span></label>
                                <input type="number" name="harga" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stok" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Produk</h4>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="id_produk" id="edit_id_produk">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="id_kategori" id="edit_id_kategori" class="form-control" required>
                            <?php 
                            mysqli_data_seek($result_kategori, 0);
                            while($kat = mysqli_fetch_assoc($result_kategori)): 
                            ?>
                            <option value="<?php echo $kat['id_kategori']; ?>">
                                <?php echo $kat['nama_kategori']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="nama_produk" id="edit_nama_produk" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga <span class="text-danger">*</span></label>
                                <input type="number" name="harga" id="edit_harga" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stok" id="edit_stok" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" name="edit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editProduk(data) {
    $('#edit_id_produk').val(data.id_produk);
    $('#edit_id_kategori').val(data.id_kategori);
    $('#edit_nama_produk').val(data.nama_produk);
    $('#edit_deskripsi').val(data.deskripsi);
    $('#edit_harga').val(data.harga);
    $('#edit_stok').val(data.stok);
    $('#modalEdit').modal('show');
}
</script>

<?php include_once "footer.php"; ?>
