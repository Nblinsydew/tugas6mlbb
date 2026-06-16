<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD Hero MLBB</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

body{
    background: linear-gradient(135deg,#0f172a,#1e3a8a);
    min-height:100vh;
    padding:40px;
}

.hero-title{
    text-align:center;
    color:#ffd700;
    font-size:35px;
    font-weight:bold;
    margin-bottom:30px;
}

form{
    max-width:500px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0px 5px 20px rgba(0,0,0,0.3);
}

label{
    display:block;
    margin-top:10px;
    font-weight:bold;
}

input[type="text"],
select{
    width:100%;
    padding:12px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:8px;
}

input[type="submit"]{
    width:100%;
    padding:12px;
    margin-top:20px;
    border:none;
    border-radius:8px;
    background:#ffd700;
    font-weight:bold;
    cursor:pointer;
}

input[type="submit"]:hover{
    background:#ffb700;
}

table{
    width:100%;
    margin-top:40px;
    border-collapse:collapse;
    background:white;
    border-radius:15px;
    overflow:hidden;
}

th{
    background:#1e40af;
    color:white;
    padding:15px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f5f5f5;
}

.btn-update{
    background:#22c55e;
    color:white;
    padding:6px 12px;
    border-radius:5px;
    text-decoration:none;
}

.btn-delete{
    background:#ef4444;
    color:white;
    padding:6px 12px;
    border-radius:5px;
    text-decoration:none;
}

</style>

</head>

<body>

<div class="hero-title">
⚔️ MOBILE LEGENDS HERO DATABASE ⚔️
</div>

<form action="output_dasar.php" method="post">

    <label>ID Hero :</label>
    <input type="text" name="id_hero" required>

    <label>Nama Hero :</label>
    <input type="text" name="nama_hero" required>

    <label>Role Hero :</label>
    <select name="role_hero">
        <option>Tank</option>
        <option>Fighter</option>
        <option>Assassin</option>
        <option>Mage</option>
        <option>Marksman</option>
        <option>Support</option>
    </select>

    <label>Lane :</label>
    <select name="lane">
        <option>EXP Lane</option>
        <option>Gold Lane</option>
        <option>Mid Lane</option>
        <option>Jungle</option>
        <option>Roam</option>
    </select>

    <label>Tingkat Kesulitan :</label>
    <select name="kesulitan">
        <option>Mudah</option>
        <option>Sedang</option>
        <option>Sulit</option>
    </select>

    <input type="submit" value="➕ Tambah Hero" name="tambah_data">

</form>

<table>

<tr>
    <th>ID Hero</th>
    <th>Nama Hero</th>
    <th>Role</th>
    <th>Lane</th>
    <th>Kesulitan</th>
    <th>Aksi</th>
</tr>

<?php

include 'koneksi.php';

$sql = "SELECT * FROM hero_mlbb";

$cek = mysqli_query($koneksi,$sql);

while($data = mysqli_fetch_array($cek)){

?>

<tr>

<td><?= $data['id_hero']; ?></td>
<td><?= $data['nama_hero']; ?></td>
<td><?= $data['role_hero']; ?></td>
<td><?= $data['lane']; ?></td>
<td><?= $data['tingkat_kesulitan']; ?></td>

<td>

<a class="btn-update"
href="./update.php?id=<?= $data['id_hero']; ?>">
Update
</a>

<a class="btn-delete"
href="delete.php?id=<?= $data['id_hero']; ?>">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>