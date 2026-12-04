xoaphim<?php
    $id = $_GET['id'];
    $sql ="DELETE FROM `phim` where id = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=phim");
?>