<?php
include 'koneksi.php';

$id_perencanaan = intval($_GET['id']);
$id_mou = intval($_GET['id_mou']);

$delete = "DELETE FROM perencanaan WHERE id_perencanaan = $id_perencanaan";
mysqli_query($conn, $delete);
header("Location: perencanaan.php?id=$id_mou");
exit;
?>