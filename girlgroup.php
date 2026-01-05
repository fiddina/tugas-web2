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
        <h1>Persediaan Lightstick Girl Group</h1>
        <table id="dataTables" class="table table-bordered">
        <thead>
            <tr>
                <th>ID Group</th><th>Nama Group</th><th>Nama Lightstick</th><th>Perusahaan</th><th>Persediaan</th>
            </tr> 
        </thead> 
        <tbody>
        <?php

        include "koneksi.php";
        $sql=$koneksi->query("select * from girlgroup order by id_group ASC");

        while($row= $sql->fetch_assoc()){
        ?>
            <tr>
                <td><?php echo $row['id_group']?></td>
                <td><?php echo $row['nama_group']?></td>
                <td><?php echo $row['nama_lightstick']?></td>
                <td><?php echo $row['Perusahaan']?></td>
                <td><?php echo $row['Persediaan']?></td>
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