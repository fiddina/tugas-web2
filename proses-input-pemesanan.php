<?php

$tanggal_pesanan = date('Y-m-d H:i:s');
$nama=$_POST['nama'];
$email=$_POST['email'];
$no_hp=$_POST['no_hp'];
$alamat_lengkap=$_POST['alamat_lengkap'];
$nama_lightstick = $_POST['nama_lightstick'];
$jumlah_barang=$_POST['jumlah_barang'];
$harga=$_POST['harga'];
$total_harga=$_POST['total_harga'];
$metode_pembayaran=$_POST['metode_pembayaran'];

include "koneksi.php";

$simpan=$koneksi->query("insert into orders(tanggal_pesanan,nama,email,no_hp,alamat_lengkap,nama_lightstick,jumlah_barang,harga,total_harga,metode_pembayaran) 
                        values ('$tanggal_pesanan', '$nama', '$email', '$no_hp','$alamat_lengkap','$nama_lightstick','$jumlah_barang','$harga','$total_harga','$metode_pembayaran')");

if($simpan==true){
    echo"<script>alert('Pesanan telah berhasil dikirim !');document.location.href='produk.php';</script>";
} else{
    echo "Error";
}




?>