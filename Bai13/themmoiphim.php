<?php
    if(isset($_POST['tenPhim']) && 
        isset($_POST['thoiLuong']) &&
        isset($_POST['nam']) &&
        isset($_POST['gioiThieu'])){
            $tenPhim = $_POST['tenPhim'];
            $thoiLuong = $_POST['thoiLuong'];
            $nam = $_POST['nam'];
            $gioiThieu = $_POST['gioiThieu'];
            if(!empty($tenPhim) &&
            !empty($thoiLuong) &&
            !empty($nam) &&
            !empty($gioiThieu)){
                $sql = "INSERT INTO `phim`(`ten_phim`, `thoi_luong`, `nam`, `gioi_thieu`) VALUES ('$tenPhim','$thoiLuong','$nam','$gioiThieu')";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=phim");
                }
                else{
                    echo "thêm không thành công!";
                }
            }else{
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm mới phim</h1>
    <form action="index.php?trang=themmoiphim" method="POST">
        <div>
            <p>Tên phim</p>
            <input name="tenPhim" type="text">
        </div>
        <div>
            <p>Thời lượng</p>
            <input name="thoiLuong" type="text">
        </div>
        <div>
            <p>Năm</p>
            <input name="nam" type="text">
        </div>
        <div>
            <p>Giới thiệu</p>
            <input name="gioiThieu" type="text">
        </div>
        <div>
           <button>Thêm</button>
        </div>
    </form>
</body>
</html>