<?php
    $id = $_GET['id'];
    $sqlPhim = "select * from phim where id = $id";
    echo $sqlPhim;
    $ketQua = mysqli_query($conn, $sqlPhim);
    $phim = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['tenPhim']) && 
        isset($_POST['thoiluong']) &&
        isset($_POST['nam'])&&
        isset($_POST['gioiThieu'])){
            $tenPhim = $_POST['tenPhim'];
            $thoiLuong = $_POST['thoiLuong'];
            $nam = $_POST['nam'];
            $gioiThieu = $_POST['gioiThieu'];
            if(!empty($tenPhim) &&
            !empty($thoiLuong) &&
            !empty($nam) &&
            !empty($gioiThieu)){
                $sql = "UPDATE `phim`
                SET`ten_phim`='$tenPhim',`thoi_luong`='$thoiLuong',`nam`='$nam',`gioi_thieu`='$gioiThieu' 
                WHERE `id`='$id'";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=phim");
                }
                else{
                    echo "cập nhật không thành công!";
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
    <?php
        
    ?>
    <h1>Cập nhật phim</h1>
    <form action="index.php?trang=capnhatphim&id=<?php echo $id ?>" method="POST">
        <div>
            <p>Tên phim</p>
            <input name="tenPhim" value="<?php echo $phim['ten_phim'] ?>" type="text">
        </div>
        <div>
            <p>Thời lượng</p>
            <input name="thoiLuong" value="<?php echo $phim['thoi_luong'] ?>" type="text">
        </div>
        <div>
            <p>Năm</p>
            <input name="nam" value="<?php echo $phim['nam'] ?>" type="text">
        </div>
        <div>
            <p>Giới thiệu</p>
            <input name="gioiThieu" value="<?php echo $phim['gioi_thieu'] ?>" type="text">
        </div>
        <div>
           <button>Cập nhật</button>
        </div>
    </form>
</body>
</html>