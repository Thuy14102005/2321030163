<?php
    include('connect.php');
    if(isset($_POST['hoTen']) && isset($_POST['matKhau'])){
        $hoTen = $_POST['hoTen'];
        $matKhau = $_POST['matKhau'];

        $sql = "SELECT * FROM `nguoi_dung` WHERE `ho_ten` = '$hoTen' and `mat_khau`= '$matKhau'";
        $ketQua = mysqli_query($conn, $sql);
        
        if(mysqli_num_rows($ketQua) > 0){
            $row = mysqli_fetch_assoc($ketQua);
            session_start();
            $_SESSION['dangNhapThanhCong'] = "sucses";
            $_SESSION['id_nguoi_dung'] = $row['id'];
            header('location: index.php');
            exit();
        } else {
            echo "Tên đăng nhập hoặc mật khẩu không chính xác";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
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
    </style>
</head>
<body>
    <h1>Đăng nhập</h1>
    <form action="Dangnhap.php" method="POST"> 
        <div>
            <p>Họ tên</p>
            <input name="hoTen" type="text">   
        </div>
        <div>
            <p>Mật khẩu</p>
            <input name="matKhau" type="password">
        </div>
        <button>Đăng nhập</button>
        <p>Chưa có tài khoản?<a href="Dangky.php">Đăng ký</a>
</p>
</form>
</body>
</html>