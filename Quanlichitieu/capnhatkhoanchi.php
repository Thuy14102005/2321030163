
<?php
    $id = $_GET['id'];
    $idNguoiDung = $_SESSION['id_nguoi_dung'];

    $sqlGiaoDich = "SELECT * FROM giao_dich
    WHERE id_giao_dich = '$id'
    AND id_nguoi_dung = '$idNguoiDung'";

    $ketQua = mysqli_query($conn, $sqlGiaoDich);
    $giaoDich = mysqli_fetch_assoc($ketQua);

    if(isset($_POST['tenDanhMuc']) &&
        isset($_POST['soTien']) &&
        isset($_POST['ngayGiaoDich']) &&
        isset($_POST['ghiChu'])){

            $tenDanhMuc = $_POST['tenDanhMuc'];
            $soTien = $_POST['soTien'];
            $ngayGiaoDich = $_POST['ngayGiaoDich'];
            $ghiChu = $_POST['ghiChu'];

            if(!empty($tenDanhMuc) &&
                !empty($soTien) &&
                !empty($ngayGiaoDich)){

                $sql = "UPDATE giao_dich
                SET id_danh_muc = '$tenDanhMuc',
                so_tien = '$soTien',
                ngay_giao_dich = '$ngayGiaoDich',
                ghi_chu = '$ghiChu'
                WHERE id_giao_dich = '$id'
                AND id_nguoi_dung = '$idNguoiDung'";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=quanlichitieu");
                    exit();
                }
                else{
                    echo "Cập nhật khoản chi không thành công!";
                }
            }
            else{
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
        }
?>

<h1>Cập nhật khoản chi</h1>

<form action="index.php?trang=capnhatkhoanchi&id=<?php echo $id ?>" method="POST">

    <div>
        <p>Danh mục chi tiêu</p>

        <select name="tenDanhMuc">

            <?php
                $sqlDanhMuc = "SELECT * FROM danh_muc
                WHERE loai = 'Chi tiêu'
                AND id_nguoi_dung = '$idNguoiDung'";

                $ketQuaDanhMuc = mysqli_query($conn, $sqlDanhMuc);

                while($row = mysqli_fetch_assoc($ketQuaDanhMuc)){
            ?>

                <option value="<?php echo $row['id_danh_muc'] ?>"
                    <?php
                        if($row['id_danh_muc'] == $giaoDich['id_danh_muc']){
                            echo "selected";
                        }
                    ?>>
                    <?php echo $row['ten_danh_muc'] ?>
                </option>

            <?php
                }
            ?>

        </select>
    </div>

    <div>
        <p>Số tiền</p>
        <input name="soTien" value="<?php echo $giaoDich['so_tien'] ?>" type="number">
    </div>

    <div>
        <p>Ngày giao dịch</p>
        <input name="ngayGiaoDich" value="<?php echo $giaoDich['ngay_giao_dich'] ?>" type="date">
    </div>

    <div>
        <p>Ghi chú</p>
        <input name="ghiChu" value="<?php echo $giaoDich['ghi_chu'] ?>" type="text">
    </div>

    <div>
        <button type="submit">Cập nhật</button>
    </div>

</form>
