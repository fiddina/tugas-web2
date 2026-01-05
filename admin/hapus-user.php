<?php

$id=$_GET['id'];

include "../koneksi.php";

$hapus=$koneksi->query("delete from users where id='$id'");

if($hapus==true){

    header("location:user.php?pesan=hapusBerhasil");

} else{
    echo "Error";
}


?>