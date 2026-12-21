
<?php
    $idNguoiDung = $_SESSION['id_nguoi_dung'];

    // Xóa tất cả giao dịch của người dùng
    $sqlGiaoDich = "DELETE FROM giao_dich
    WHERE id_nguoi_dung = '$idNguoiDung'";

    $ketQuaGiaoDich = mysqli_query($conn, $sqlGiaoDich);

    // Xóa tài khoản người dùng
    if ($ketQuaGiaoDich) {
        $sqlTaiKhoan = "DELETE FROM nguoi_dung
        WHERE id = '$idNguoiDung'";

        $ketQuaTaiKhoan = mysqli_query($conn, $sqlTaiKhoan);

        if ($ketQuaTaiKhoan) {

            // Hủy phiên đăng nhập
            session_destroy();

            // Chuyển về trang đăng ký
            header("location: dangky.php");
            exit();
        }
    }
?>
