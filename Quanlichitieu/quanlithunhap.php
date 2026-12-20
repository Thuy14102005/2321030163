
<?php
    $idNguoiDung = $_SESSION['id_nguoi_dung'];

    $sql = "SELECT * FROM giao_dich
    WHERE id_nguoi_dung = '$idNguoiDung'";

    $ketQua = mysqli_query($conn, $sql);
?>

<style>
    .tieu-de-thu-nhap {
        color: #126443;
        margin-bottom: 20px;
    }

    .khu-vuc-thu-nhap {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
    }

    .them-thu-nhap {
        display: inline-block;
        background-color: #126443;
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #dddddd;
        padding: 12px;
        text-align: center;
    }

    th {
        background-color: #e8f5e9;
        color: #126443;
    }

    .cap-nhat {
        color: green;
    }

    .xoa {
        color: red;
    }
</style>

<h1 class="tieu-de-thu-nhap">Quản lý thu nhập</h1>

<div class="khu-vuc-thu-nhap">

    <a href="index.php?trang=themthunhap" class="them-thu-nhap">
        + Thêm thu nhập
    </a>

    <table>
        <tr>
            <th>STT</th>
            <th>Danh mục</th>
            <th>Số tiền</th>
            <th>Ngày giao dịch</th>
            <th>Ghi chú</th>
            <th>Chức năng</th>
        </tr>

        <?php
            $stt = 1;

            while($row = mysqli_fetch_assoc($ketQua)){

                $idDanhMuc = $row['id_danh_muc'];

                $sqlDanhMuc = "SELECT * FROM danh_muc
                WHERE id_danh_muc = '$idDanhMuc'
                AND loai = 'Thu nhập'
                AND id_nguoi_dung = '$idNguoiDung'";

                $ketQuaDanhMuc = mysqli_query($conn, $sqlDanhMuc);

                if(mysqli_num_rows($ketQuaDanhMuc) > 0){

                    $danhMuc = mysqli_fetch_assoc($ketQuaDanhMuc);
        ?>

        <tr>
            <td><?php echo $stt ?></td>

            <td><?php echo $danhMuc['ten_danh_muc'] ?></td>

            <td><?php echo number_format($row['so_tien']) ?> VNĐ</td>

            <td><?php echo $row['ngay_giao_dich'] ?></td>

            <td><?php echo $row['ghi_chu'] ?></td>

            <td>
                <a href="index.php?trang=capnhatthunhap&id=<?php echo $row['id_giao_dich'] ?>" class="cap-nhat">Sửa</a>

                <a href="index.php?trang=xoakhoanthu&id=<?php echo $row['id_giao_dich'] ?>" class="xoa">Xóa</a>
            </td>
        </tr>

        <?php
                    $stt++;
                }
            }
        ?>

    </table>

</div>
