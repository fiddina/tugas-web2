<?php include "header.php"; ?>
<!doctype HTML>
<html>
<head>
    <title>BONG STORE</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="DataTables/datatables.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-12">
        <h1>Data Pemesanan</h1>
        <table id="dataTables" class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Nama Pelanggan</th><th>Email</th><th>No HP</th><th>Alamat</th><th>Nama Lightstick</th>
            </tr> 
        </thead> 
        <tbody>
        <?php

        include "koneksi.php";
        $sql=$koneksi->query("select * from orders order by id ASC");

        while($row= $sql->fetch_assoc()){
        ?>
            <tr>
                <td><?php echo $row['id']?></td>
                <td><?php echo $row['nama']?></td>
                <td><?php echo $row['email']?></td>
                <td><?php echo $row['no_hp']?></td>
                <td><?php echo $row['alamat_lengkap']?></td>
                <td><?php echo $row['nama_lightstick']?></td>
            </tr>
        <?php    
        }
        ?>
        </tbody>
        </table>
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

</script>

</body>
</html>