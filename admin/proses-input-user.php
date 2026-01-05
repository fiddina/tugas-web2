<?php
  session_start();
  if (empty($_SESSION['id'])){
    header("location:../login.php");
  }
?>
<?php

$username=$_POST['username'];
$email=$_POST['email'];
$password=md5($_POST['username']);
$token=md5($username.$password);
$status=1;

include "../koneksi.php";

$simpan=$koneksi->query("insert into users(username,password,email,last_login,created_at) 
                        values ('$username','$password', '$email', now(),now())");

if($simpan==true){

    header("location:user.php?pesan=inputBerhasil");
} else{
    echo "Error";
}




?>