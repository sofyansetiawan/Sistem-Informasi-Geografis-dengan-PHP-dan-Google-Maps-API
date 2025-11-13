<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?></title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/datatable-bootstrap.css" rel="stylesheet">
    <script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  </head>
  <body>
    <div class="container">
      <div class="row">
        <div class="tengah">
          <div class="head-depan tengah">
            <div class="row">
              <div class="col-md-1">
                <img class="img-responsive margin-b10" src="img/logo-logo.png" width="100" height="100" alt="Logo SMA Karangan" />
              </div>
              <div class="col-md-11">
                <h1 class="judul-head">Sistem Informasi Geografis Jasa Web</h1>
                <p><i class="fa fa-map-marker fa-fw"></i> Sistem Informasi yang memuat data jasa-jasa penyedia dan developer website di Indonesia</p>
              </div>
            </div>
            <hr class="hr1 margin-b-10" />
          </div>
        </div>
      </div>
    </div>
    <div class="container margin-b70">
    <nav class="navbar navbar-default navbar-utama" role="navigation">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
          <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
            <span class="sr-only">Status</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse navbar-ex1-collapse">
          <ul class="nav navbar-nav">
            <li><a href="index.php"><i class="fa fa-home"></i> HALAMAN DEPAN</a></li>
            <li><a href="data.php"><i class="fa fa-list-ul"></i> DATA JASA WEB</a></li>
            <li><a href="peta.php"><i class="fa fa-map-marker"></i> PETA PERSEBARAN JASA WEB</a></li>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="fa fa-shopping-cart"></i> TOKO ONLINE <b class="caret"></b>
              </a>
              <ul class="dropdown-menu">
                <li><a href="produk.php"><i class="fa fa-shopping-bag"></i> Katalog Produk</a></li>
                <li><a href="keranjang.php"><i class="fa fa-shopping-cart"></i> Keranjang Belanja
                  <?php 
                  if(isset($_SESSION)) {
                    $session_id = session_id();
                    $sql_cart = "SELECT SUM(jumlah) as total FROM keranjang WHERE session_id = '$session_id'";
                    $result_cart = mysqli_query($koneksi, $sql_cart);
                    if($row_cart = mysqli_fetch_assoc($result_cart)) {
                      $cart_count = $row_cart['total'] ? $row_cart['total'] : 0;
                      if($cart_count > 0) {
                        echo '<span class="badge">' . $cart_count . '</span>';
                      }
                    }
                  }
                  ?>
                </a></li>
                <li><a href="transaksi.php"><i class="fa fa-list"></i> Daftar Transaksi</a></li>
                <li class="divider"></li>
                <li><a href="admin_produk.php"><i class="fa fa-cogs"></i> Admin Produk</a></li>
              </ul>
            </li>
            <li><a href="about.php" data-toggle="modal" data-target="#about"><i class="fa fa-user"></i> ABOUT</a></li>
          </ul>
        </div><!-- /.navbar-collapse -->
      </nav>