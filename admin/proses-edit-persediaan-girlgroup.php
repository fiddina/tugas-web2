<?php

include "../koneksi.php";

$id_group=$_POST['id_group'];
$nama_group=$_POST['nama_group'];
$nama_lightstick=$_POST['nama_lightstick'];
$Perusahaan=$_POST['Perusahaan'];
$Persediaan=$_POST['Persediaan'];

$sql=$koneksi->query("select * from girlgroup where id_group='$id_group'");
$row=$sql->fetch_assoc();

if($row['password']==$password){

  $ubah=$koneksi->query("update girlgroup set nama_group='$nama_group', nama_lightstick='$nama_lightstick', Perusahaan='$Perusahaan', Persediaan='$Persediaan' where id_group='$id_group'");

} else{

  $ubah=$koneksi->query("update girlgroup set nama_group='$nama_group', nama_lightstick='$nama_lightstick', Perusahaan='$Perusahaan', Persediaan='$Persediaan', password='$new_password' where id_group='$id_group'");

}

if($ubah==true){

    header("location:edit-girlgroup.php?pesan=editBerhasil");
} else{
    echo "Error";
}

?>