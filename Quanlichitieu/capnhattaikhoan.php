<?php
    $id = $_GET['id'];
    $sqlTaiKhoan = "select * from nguoi_dung where id = $id";
    $ketQua = mysqli_query($conn, $sqlTaiKhoan);
    $taiKhoan = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['hoTen']) && 
        isset($_POST['matKhau']) &&
        isset($_POST['email']) &&
        isset($_POST['soDienThoai'])){
            $hoTen = $_POST['hoTen'];
            $matKhau = $_POST['matKhau'];
            $email = $_POST['email'];
            $soDienThoai = $_POST['soDienThoai'];
            if(!empty($hoTen) &&
            !empty($matKhau) &&
            !empty($email) &&
            !empty($soDienThoai)){
                $sql = "UPDATE `nguoi_dung` 
                SET `ho_ten`='$hoTen',`mat_khau`='$matKhau',`email`='$email',`so_dien_thoai`='$soDienThoai' 
                WHERE `id`='$id'";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=taikhoancuatoi");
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
    <?php
        
    ?>
    <h1>Cập nhật tài khoản</h1>
    <form action="index.php?trang=capnhattaikhoan&id=<?php echo $id ?>" method="POST">
        <div>
            <p>Họ tên</p>
            <input name="hoTen" value="<?php echo $taiKhoan['ho_ten'] ?>" type="text">
        </div>
        <div>
            <p>Mật khẩu</p>
            <input name="matKhau" value="<?php echo $taiKhoan['mat_khau'] ?>" type="password">
        </div>
        <div>
            <p>Email</p>
            <input name="email" value="<?php echo $taiKhoan['email'] ?>" type="email">
        </div>
        <div>
            <p>Số điện thoại</p>
            <input name="soDienThoai" value="<?php echo $taiKhoan['so_dien_thoai'] ?>" type="tel">
        </div>
        <div>
           <button>Cập nhật</button>
        </div>
    </form>
</body>
</html>