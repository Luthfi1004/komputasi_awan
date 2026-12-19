<?php

$hostname = "localhost";
$user = "root";
$password = "";
$db_name = "data_mhs";

$koneksi = mysqli_connect($hostname,$user,$password,$db_name);
if(!$koneksi){
    die("Koneksi Gagal Terhubung".mysqli_connect_error());
}