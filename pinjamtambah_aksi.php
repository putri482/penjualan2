<?php
include "../../../koneksi.php";

if(isset($_POST['tomboltambah'])){

    $idpinjam = $_POST['idpinjam'];
    $idpetugas = $_POST['idpetugas'];
    $idsiswa = $_POST['idsiswa'];
    $idbuku = $_POST['idbuku'];
    $waktupinjam = $_POST['waktupinjam'];

    $sql = "INSERT INTO tbl_pinjam
    (idpinjam, idpetugas, idsiswa, idbuku, waktupinjam)
    VALUES
    ('$idpinjam', '$idpetugas', '$idsiswa', '$idbuku', '$waktupinjam')";

    $query = mysqli_query($db, $sql);

    if($query){
        header('Location:../../index.php?page=pinjam&status=sukses');
    }else{
        header('Location:../../index.php?page=pinjam&status=gagal');
    }

}else{
    die("Akses dilarang...!!!");
}
?>