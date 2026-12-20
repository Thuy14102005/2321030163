
<?php
    if(isset($_POST['tenDanhMuc']) &&
       isset($_POST['soTien']) &&
       isset($_POST['ngayGiaoDich']) &&
       isset($_POST['ghiChu'])){

        $idNguoiDung = $_SESSION['id_nguoi_dung'];
        $idDanhMuc = $_POST['tenDanhMuc'];
        $soTien = $_POST['soTien'];
        $ngayGiaoDich = $_POST['ngayGiaoDich'];
        $ghiChu = $_POST['ghiChu'];

        if(!empty($idDanhMuc) &&
           !empty($soTien) &&
           !empty($ngayGiaoDich)){

            $sql = "INSERT INTO giao_dich
            (id_nguoi_dung, id_danh_muc, so_tien, ngay_giao_dich, ghi_chu)
            VALUES
            ('$idNguoiDung', '$idDanhMuc', '$soTien', '$ngayGiaoDich', '$ghiChu')";

            if(mysqli_query($conn, $sql)){
                header('location: index.php?trang=quanlichitieu');
                exit();
            }
            else{
                echo "Thêm khoản chi thất bại!";
            }
        }
        else{
            echo "Vui lòng nhập đầy đủ thông tin!";
        }
    }
?>

<style>
    body {
        font-family: Arial;
        background-color: #e8f5e9;
    }

    h1 {
        color: green;
        text-align: center;
    }

    form {
        background-color: white;
        width: 350px;
        margin: auto;
        padding: 20px;
        border-radius: 10px;
    }

    div {
        margin-bottom: 15px;
    }

    input {
        width: 95%;
        padding: 10px;
    }

    select {
        width: 100%;
        padding: 10px;
    }

    button {
        background-color: green;
        color: white;
        padding: 10px 20px;
        border: none;
    }
</style>

<h1>Thêm khoản chi</h1>

<form action="index.php?trang=themkhoanchi" method="POST">

    <div>
        <p>Danh mục khoản chi</p>

        <select name="tenDanhMuc" required>
            <option value="">-- Chọn danh mục --</option>

            <?php
                $idNguoiDung = $_SESSION['id_nguoi_dung'];

                $sqlDanhMuc = "SELECT * FROM danh_muc
                WHERE loai = 'Chi tiêu'
                AND id_nguoi_dung = '$idNguoiDung'";

                $ketQuaDanhMuc = mysqli_query($conn, $sqlDanhMuc);

                while($row = mysqli_fetch_assoc($ketQuaDanhMuc)){
            ?>

                <option value="<?php echo $row['id_danh_muc']; ?>">
                    <?php echo $row['ten_danh_muc']; ?>
                </option>

            <?php
                }
            ?>
        </select>
    </div>

    <div>
        <p>Số tiền</p>
        <input type="number" name="soTien" min="1" required>
    </div>

    <div>
        <p>Ngày giao dịch</p>
        <input type="date" name="ngayGiaoDich" required>
    </div>

    <div>
        <p>Ghi chú</p>
        <input type="text" name="ghiChu">
    </div>

    <div>
        <button type="submit">Thêm</button>
    </div>

</form>
