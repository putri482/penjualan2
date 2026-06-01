<?php
include "../../../koneksi.php";

$idpinjam  = $_POST['idpinjam'];
$idpetugas = $_POST['idpetugas'];
$idsiswa   = $_POST['idsiswa'];
$idbuku    = $_POST['idbuku'];

$sql = "UPDATE tbl_pinjam SET
            idpetugas = '$idpetugas',
            idsiswa = '$idsiswa',
            idbuku = '$idbuku'
        WHERE idpinjam = '$idpinjam'";

$query = mysqli_query($db, $sql);

if($query){
    echo "
    <script>
        alert('Data berhasil diubah');
        window.location='../../index.php?page=pinjam';
    </script>
    ";
}else{
    echo "
    <script>
        alert('Data gagal diubah');
        window.history.back();
    </script>
    ";
}
?>