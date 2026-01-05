<?php include "header.php"; ?>
<!doctype HTML>
<html>
<head>
    <title>Form Input </title>

<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="proses-input-persediaan-girlgroup.php" method="POST">
                    <div class="form-group">
                        <label for="nama_group">Nama Group</label>
                        <input type="text" name="nama_group" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="nama_lightstick">Nama Lightstick</label>
                        <input type="text" name="nama_lightstick" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="Perusahaan">Perusahaan</label>
                        <input type="text" name="Perusahaan" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="Persediaan">Persediaan</label>
                        <textarea name="Persediaan" class="form-control"></textarea>
                    </div>

                    <input type="submit" name="kirim" value="SIMPAN" class="btn btn-info">
                    <input type="reset" name="kosongkan" value="Kosongkan" class="btn btn-danger">
                    <button class="btn btn-warning"><a href="edit-girlgroup.php">Kembali</button>
                </form>
            </div>
        </div>
    </div>

<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>

</body>
</html>