
<?php
    $idNguoiDung = $_SESSION['id_nguoi_dung'];

    $sql = "SELECT * FROM giao_dich
    WHERE id_nguoi_dung = '$idNguoiDung'";

    $ketQua = mysqli_query($conn, $sql);
?>

<style>
    .tieu-de-khoan-chi {
        color: #126443;
        margin-bottom: 20px;
    }

    .khu-vuc-chi-tieu {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
    }

    .them-khoan-chi {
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

    .sua {
        color: green;
    }

    .xoa {
        color: red;
    }
</style>

<h1 class="tieu-de-khoan-chi">Quản lý khoản chi</h1>

<div class="khu-vuc-chi-tieu">

    <a href="index.php?trang=themkhoanchi" class="them-khoan-chi">
        + Thêm khoản chi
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
                AND loai = 'Chi tiêu'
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
                <a href="index.php?trang=xoachitieu&id=<?php echo $row['id_giao_dich'] ?>" class="xoa">Xóa</a>

                <a href="index.php?trang=capnhatkhoanchi&id=<?php echo $row['id_giao_dich'] ?>" class="sua">Sửa</a>
            </td>
        </tr>

        <?php
                    $stt++;
                }
            }
        ?>

    </table>

</div>
