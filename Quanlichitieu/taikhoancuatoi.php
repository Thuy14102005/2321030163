
<?php
    $idNguoiDung = $_SESSION['id_nguoi_dung'];

    $sql = "SELECT * FROM nguoi_dung
    WHERE id = '$idNguoiDung'";

    $ketQua = mysqli_query($conn, $sql);

    $taiKhoan = mysqli_fetch_assoc($ketQua);
?>

<style>
    .tieu-de-tai-khoan {
        color: #126443;
        margin-bottom: 20px;
    }

    .khu-vuc-tai-khoan {
        background-color: white;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #eeeeee;
        width: 600px;
    }

    .thong-tin {
        margin-bottom: 20px;
    }

    .thong-tin label {
        display: block;
        margin-bottom: 8px;
        color: #555555;
    }

    .thong-tin p {
        background-color: #f5f7f5;
        padding: 12px;
        border-radius: 6px;
        margin: 0;
    }

    .nut-cap-nhat {
        display: inline-block;
        background-color: #126443;
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 8px;
    }

    .nut-xoa-tai-khoan {
        display: flex;
        justify-content: flex-end;
        background-color: #dc3545;
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 8px;
    }
</style>

<h1 class="tieu-de-tai-khoan">Tài khoản của tôi</h1>

<div class="khu-vuc-tai-khoan">

    <div class="thong-tin">
        <label>Họ và tên</label>
        <p><?php echo $taiKhoan['ho_ten']; ?></p>
    </div>

    <div class="thong-tin">
        <label>Email</label>
        <p><?php echo $taiKhoan['email']; ?></p>
    </div>

    <div class="thong-tin">
        <label>Số điện thoại</label>
        <p><?php echo $taiKhoan['so_dien_thoai']; ?></p>
    </div>

    <div class="thong-tin">
        <label>Mật khẩu</label>
        <p>********</p>
    </div>

    <a class="nut-cap-nhat" href="index.php?trang=capnhattaikhoan&id=<?php echo $idNguoiDung ?>">
        Cập nhật tài khoản
    </a>

    <form action="index.php?trang=xoataikhoan" method="POST" 
        onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản không? Tất cả giao dịch của bạn cũng sẽ bị xóa!');">

        <button type="submit" class="nut-xoa-tai-khoan">
            Xóa tài khoản
        </button>

    </form>

</div>
