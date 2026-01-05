<?php

include "../koneksi.php";

$id=$_POST['id'];
$username=$_POST['username'];
$password=$_POST['password'];
$new_password=md5($_POST['password']);
$email=$_POST['email'];

$sql=$koneksi->query("select * from users where id='$id'");
$row=$sql->fetch_assoc();

if($row['password']==$password){

  $ubah=$koneksi->query("update users set username='$username', email='$email' where id='$id'");

} else{

  $ubah=$koneksi->query("update users set username='$username', email='$email', password='$new_password' where id='$id'");

}

if($ubah==true){

    header("location:user.php?pesan=editBerhasil");
} else{
    echo "Error";
}

?>