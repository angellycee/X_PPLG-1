<?php
include 'proses.php';

function hapus($id_kontak){
    $query = "DELETE FROM kontak WHERE id_kontak='$id_kontak'";
    mysqli_query(db(), $query);
}

hapus($_GET['id_kontak']);
?>

<script>
location.href="../Halaman_utama.php";
</script>
