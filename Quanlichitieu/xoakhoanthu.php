<?php
    $id = $_GET['id'];
    $sql ="DELETE FROM `giao_dich` where id_giao_dich = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=quanlithunhap");
?>

