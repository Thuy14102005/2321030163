<?php
    include('connect.php');

    if(isset($_POST['hoTen']) && isset($_POST['email']) 
       && isset($_POST['soDienThoai']) && isset($_POST['matKhau'])){

        $hoTen = $_POST['hoTen'];
        $email = $_POST['email'];
        $soDienThoai = $_POST['soDienThoai'];
        $matKhau = $_POST['matKhau'];

        $sql = "INSERT INTO nguoi_dung
        (ho_ten, email, so_dien_thoai, mat_khau)
        VALUES ('$hoTen', '$email', '$soDienThoai', '$matKhau')";

        $ketQua = mysqli_query($conn, $sql);

        if($ketQua){

            $sqlTaiKhoan = "SELECT * FROM nguoi_dung
            WHERE email = '$email'";

            $ketQuaTaiKhoan = mysqli_query($conn, $sqlTaiKhoan);
            $taiKhoan = mysqli_fetch_assoc($ketQuaTaiKhoan);

            $idNguoiDung = $taiKhoan['id'];

            $sqlDanhMuc = "INSERT INTO danh_muc
            (ten_danh_muc, loai, id_nguoi_dung)
            VALUES
            ('Tiền lương', 'Thu nhập', '$idNguoiDung'),
            ('Tiền thưởng', 'Thu nhập', '$idNguoiDung'),
            ('Tiền phụ cấp', 'Thu nhập', '$idNguoiDung'),
            ('Thu nhập khác', 'Thu nhập', '$idNguoiDung'),
            ('Ăn uống', 'Chi tiêu', '$idNguoiDung'),
            ('Đi lại', 'Chi tiêu', '$idNguoiDung'),
            ('Mua sắm', 'Chi tiêu', '$idNguoiDung'),
            ('Học tập', 'Chi tiêu', '$idNguoiDung'),
            ('Giải trí', 'Chi tiêu', '$idNguoiDung'),
            ('Hóa đơn', 'Chi tiêu', '$idNguoiDung')";

            $ketQuaDanhMuc = mysqli_query($conn, $sqlDanhMuc);

            if($ketQuaDanhMuc){
                header('location: dangnhap.php');
                exit();
            }
            else{
                echo "Tạo danh mục không thành công!";
                echo mysqli_error($conn);
            }

        } else {
            echo "Đăng ký thất bại";
            echo mysqli_error($conn);
        }
    }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>

    <style>
        body {
            font-family: Arial;
            background-color: #e8f5e9;
            text-align: center;
        }

        h1 {
            color: green;
        }

        form {
            background-color: white;
            width: 300px;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
        }

        input {
            width: 90%;
            padding: 10px;
            margin-bottom: 15px;
        }

        button {
            background-color: green;
            color: white;
            padding: 10px 20px;
            border: none;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>

    <h1>Đăng ký FinTrack</h1>

    <form action="Dangky.php" method="POST">

        <p>Họ tên</p>
        <input type="text" name="hoTen">

        <p>Email</p>
        <input type="text" name="email">

        <p>Số điện thoại</p>
        <input type="text" name="soDienThoai">

        <p>Mật khẩu</p>
        <input type="password" name="matKhau">

        <br><br>

        <button type="submit">Đăng ký</button>

        <p>Đã có tài khoản? 
            <a href="Dangnhap.php">Đăng nhập</a>
        </p>

    </form>

</body>
</html>
