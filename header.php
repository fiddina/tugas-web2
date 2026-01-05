<!DOCTYPE html>
<html>
  <head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BONG STORE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
		<link href="bootstrap/css/dataTables.bootstrap.min.css" rel="stylesheet">
		<link href="bootstrap/css/styles.css" rel="stylesheet">
		<style>
      body {
        padding-top: 60px;
      }
		</style>
  </head>
  <body>
    
	<!-- Awal script Navbar -->
    <nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
            <span class="sr-only">Toggle Nav</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="index.php">BONG STORE</a>
        </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
          <ul class="nav navbar-nav navbar-right">
            <li class="active">
							<a href="index.php"><span class="glyphicon glyphicon-home"></span> Home <span class="sr-only">(current)</span></a>
						</li>
            <li>
							<a href="produk.php"><span class="glyphicon glyphicon-th-large"></span> Produk</a>
						</li>
						<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><span class="glyphicon glyphicon-tasks"></span> Persediaan <span class="caret"></span>
						</a>
							<ul class="dropdown-menu">
								<li><a href="boygroup.php">BOY GROUP</a>
								<li><a href="girlgroup.php">GIRL GROUP</a></li>
							</ul>
						</li>
            <li>
							<a href="data-pemesanan.php"><span class="glyphicon glyphicon-retweet"></span> Data Pemesanan</a>
						</li>
            <li>
							<a href="contact.php"><span class="glyphicon glyphicon-info-sign"></span> Contact Us</a>
						</li>
            <li>
							<a href="login.php"><span class="glyphicon glyphicon-lock"></span> Login</a>
						</li>
          </ul>
        </div>
      </div>
    </nav><!-- Akhir script Navbar -->