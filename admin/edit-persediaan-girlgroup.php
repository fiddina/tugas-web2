<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header.php"; ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="proses-edit-persediaan-girlgroup.php" method="POST">
                <?php
                $id=$_GET['id'];
                include "../koneksi.php";
                $tampil=$koneksi->query("select * from girlgroup where id_group='$id'");
                $row=$tampil->fetch_assoc();
                ?>
                    <div class="form-group">
                        <label for="nama_group">Nama Group</label>
                        <input type="hidden" name="id_group" value="<?php echo $row['id_group']?>" class="form-control">
                        <input type="text" name="nama_group" value="<?php echo $row['nama_group']?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="nama_lightstick">Nama Lightstick</label>
                        <input type="text" name="nama_lightstick" value="<?php echo $row['nama_lightstick']?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Perusahaan:</label>
                        <input type="text" name="Perusahaan" value="<?php echo $row['Perusahaan']; ?>" class="form-control">
                    </div>
            
                    <div class="form-group">
                        <label>Persediaan:</label>
                        <input type="text" name="Persediaan" value="<?php echo $row['Persediaan']; ?>" class="form-control" required>
                    </div>  

                    <input type="submit" name="kirim" value="UBAH" class="btn btn-info">
                    <input type="reset" name="kosongkan" value="Kosongkan" class="btn btn-danger">
                </form>
            </div>
        </div>
    </div>