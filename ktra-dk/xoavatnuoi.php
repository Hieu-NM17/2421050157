<?php
include 'connect.php';
$id = $_GET['id'];
$sql_giong = "DELETE FROM `giong` WHERE vat_nuoi_id = '$id'";
mysqli_query($conn, $sql_giong);
$sql = "DELETE FROM `vat_nuoi` WHERE id = '$id'";
mysqli_query($conn, $sql);
header('Location: index.php?page_layout=vatnuoi');
