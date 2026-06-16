<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "tugas6_mlbb"
);

if(mysqli_connect_errno()){
    echo "Gagal terkoneksi";
}

?>