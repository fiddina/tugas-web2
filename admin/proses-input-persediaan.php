<?php

$id_group=$_POST['id_group'];
$nama_group=$_POST['nama_group'];
$nama_lightstick=$_POST['nama_lightstick'];
$Perusahaan=$_POST['Perusahaan'];
$Persediaan=$_POST['Persediaan'];

include "../koneksi.php";

$simpan=$koneksi->query("insert into boygroup(id_group,nama_group,nama_lightstick,Perusahaan,Persediaan) 
                        values ('$id_group', '$nama_group', '$nama_lightstick', '$Perusahaan', '$Persediaan')");

if($simpan==true){

    header("location:edit-boygroup.php?pesan=inputBerhasil");
} else{
    echo "Error";
}




?>