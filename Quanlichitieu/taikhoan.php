
<style>
    table {
        width: 100%;
    }

    tr, th, td {
        border: 1px solid black;
    }

    a {
        text-decoration: none;
    }

    .xoa {
        color: red;
    }

    .capnhat {
        color: green;
    }
</style>

<!-- <a href="index.php?trang=themmoitaikhoan">Thêm mới</a> -->

<h1>Danh sách tài khoản</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Họ tên</th>
        <th>Email</th>
        <th>Số điện thoại</th>
        <th>Chức năng</th>
    </tr>

    <?php
        $sql = "select * from nguoi_dung";
        $ketQua = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_assoc($ketQua)){
    ?>

    <tr>
        <td><?php echo $row['id'] ?></td>
        <td><?php echo $row['ho_ten'] ?></td>
        <td><?php echo $row['email'] ?></td>
        <td><?php echo $row['so_dien_thoai'] ?></td>

        <td>
            <a href="index.php?trang=xoataikhoan&id=<?php echo $row['id'] ?>" class="xoa">Xóa</a>

            <a href="index.php?trang=capnhattaikhoan&id=<?php echo $row['id'] ?>" class="capnhat">Cập nhật</a>
        </td>
    </tr>

    <?php
        }
    ?>
</table>
