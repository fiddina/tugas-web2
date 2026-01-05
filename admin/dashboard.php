<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Include koneksi database
include "../koneksi.php";

// Ambil data user dari database
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $koneksi->query($sql);
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="DataTables/datatables.min.css" rel="stylesheet">
</head>
<body>
    
    <?php include "header.php"; ?>
    
    <div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				<div class="jumbotron">
					<h3><div class="user-name">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></div></h3>
                    <h2>Selamat Datang di Dashboard</h2>
                    <p>Anda berhasil login ke sistem.</p>
                </div>
            </div>
		</div>
    </div>


    





<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>

<script src="DataTables/datatables.min.js"></script>

<script type="text/javascript">
 $(document).ready(function(){
     $('#dataTables').DataTable();
 });
</body>
</html>
<?php
// Tutup koneksi database
$koneksi->close();
?>