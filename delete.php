<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query(
$koneksi,
"DELETE FROM hero_mlbb
WHERE id_hero='$id'"
);

header("location:dasar.php");

?>