<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Hero MLBB</title>

    <style>

        form {
            width: 300px;
            margin: 0 auto;
            font-family: Times New Roman, sans-serif;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        body{
            width: 100%;
            height: 80vh;
            margin: 72px 0 -72px 0;
            background-size: auto;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"]{
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: none;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        input[type="submit"]{
            background-color: gold;
            padding: 10px 20px;
            margin-top: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover{
            background-color: orange;
        }

    </style>

</head>
<body>

<?php

include 'koneksi.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $ambil = mysqli_query(
        $koneksi,
        "SELECT * FROM hero_mlbb WHERE id_hero='$id'"
    );

    while($edit = mysqli_fetch_array($ambil)){

?>

<form action="" method="post">

    <label>ID Hero :</label>
    <input type="text"
           name="id_hero"
           value="<?= $edit['id_hero'] ?>">

    <label>Nama Hero :</label>
    <input type="text"
           name="nama_hero"
           value="<?= $edit['nama_hero'] ?>">

    <label>Role Hero :</label>
    <input type="text"
           name="role_hero"
           value="<?= $edit['role_hero'] ?>">

    <label>Lane :</label>
    <input type="text"
           name="lane"
           value="<?= $edit['lane'] ?>">

    <label>Tingkat Kesulitan :</label>
    <input type="text"
           name="tingkat_kesulitan"
           value="<?= $edit['tingkat_kesulitan'] ?>">

    <input type="submit"
           value="Update"
           name="edit_data">

</form>

<?php
    }
}
?>

</body>
</html>

<?php

if(isset($_POST['edit_data'])){

    $id_hero = $_POST['id_hero'];
    $nama_hero = $_POST['nama_hero'];
    $role_hero = $_POST['role_hero'];
    $lane = $_POST['lane'];
    $tingkat_kesulitan = $_POST['tingkat_kesulitan'];

    $query = "UPDATE hero_mlbb SET
                nama_hero='$nama_hero',
                role_hero='$role_hero',
                lane='$lane',
                tingkat_kesulitan='$tingkat_kesulitan'
              WHERE id_hero='$id_hero'";

    if(mysqli_query($koneksi,$query)){

        echo "<script>
        alert('Data Hero Berhasil Di Update');
        window.location.href='dasar.php';
        </script>";

    }

}

?>