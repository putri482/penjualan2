<?php
include("../../../koneksi.php");

if(isset($_POST['tomboltambah'])){
    $idpetugas = $_POST['idpetugas'];
    $namapetugas = $_POST['namapetugas'];
    $hp = $_POST['hp'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $created_at = date('Y-m-d H:i:s');
    $updated_at = date('Y-m-d H:i:s');

    $sql = "INSERT INTO tbl_petugas
            (idpetugas, namapetugas, hp, username, password, created_at, updated_at)
            VALUES
            ('$idpetugas', '$namapetugas', '$hp', '$username', '$password', '$created_at', '$updated_at')";

    $query = mysqli_query($db, $sql);

    if($query){
        header('Location:../../index.php?page=petugas&status=sukses');
    }else{
        echo mysqli_error($db);
    }
}else{
    die("Akses dilarang...!!!");
}
?>