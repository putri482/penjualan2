<?php
include "../../../koneksi.php";

if(isset($_GET['idpinjam'])){
    $idpinjam = $_GET['idpinjam'];
    $sql = "DELETE FROM tbl_pinjam WHERE idpinjam = $idpinjam"
    $query = mysqli_query($db, $sql);

    if($query){
        header('location: ../../index.php?page');
    }else{
        die("Gagal menghapus...");
    }
}else{
    die("Akses dilarang!");
}

?>