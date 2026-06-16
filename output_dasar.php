<?php

include "koneksi.php";

if(isset($_POST['tambah_data'])){

    $id_hero = $_POST['id_hero'];
    $nama_hero = $_POST['nama_hero'];
    $role_hero = $_POST['role_hero'];
    $lane = $_POST['lane'];
    $kesulitan = $_POST['kesulitan'];

    $query = "INSERT INTO hero_mlbb
    VALUES
    (
        '$id_hero',
        '$nama_hero',
        '$role_hero',
        '$lane',
        '$kesulitan'
    )";

    if(mysqli_query($koneksi,$query)){
        echo "<script>
        alert('Data Hero Berhasil Ditambahkan');
        window.location.href='dasar.php';
        </script>";
    }
}

?>