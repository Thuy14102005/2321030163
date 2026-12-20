
<?php
    $idNguoiDung = $_SESSION['id_nguoi_dung'];

    $sqlTaiKhoan = "SELECT * FROM nguoi_dung WHERE id = '$idNguoiDung'";
    $ketQuaTaiKhoan = mysqli_query($conn, $sqlTaiKhoan);
    $taiKhoan = mysqli_fetch_assoc($ketQuaTaiKhoan);

    $thang = date('Y-m');

    $tongThuNhap = 0;
    $tongChiTieu = 0;

    $sql = "SELECT * FROM giao_dich
    WHERE id_nguoi_dung = '$idNguoiDung'
    AND ngay_giao_dich LIKE '$thang%'";

    $ketQua = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($ketQua)){
        $idDanhMuc = $row['id_danh_muc'];

        $sqlDanhMuc = "SELECT * FROM danh_muc
        WHERE id_danh_muc = '$idDanhMuc'
        AND id_nguoi_dung = '$idNguoiDung'";

        $ketQuaDanhMuc = mysqli_query($conn, $sqlDanhMuc);

        if(mysqli_num_rows($ketQuaDanhMuc) > 0){
            $danhMuc = mysqli_fetch_assoc($ketQuaDanhMuc);

            if($danhMuc['loai'] == 'Thu nhập'){
                $tongThuNhap = $tongThuNhap + $row['so_tien'];
            }
            else if($danhMuc['loai'] == 'Chi tiêu'){
                $tongChiTieu = $tongChiTieu + $row['so_tien'];
            }
        }
    }

    $soDu = $tongThuNhap - $tongChiTieu;

    $namHienTai = date('Y');

    $thuNhapTheoThang = array(0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);
    $chiTieuTheoThang = array(0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);

    $sqlBieuDo = "SELECT * FROM giao_dich
    WHERE id_nguoi_dung = '$idNguoiDung'
    AND ngay_giao_dich >= '$namHienTai-01-01'
    AND ngay_giao_dich <= '$namHienTai-12-31'";

    $ketQuaBieuDo = mysqli_query($conn, $sqlBieuDo);

    while($row = mysqli_fetch_assoc($ketQuaBieuDo)){
        $thangGiaoDich = (int)substr($row['ngay_giao_dich'], 5, 2);
        $idDanhMuc = $row['id_danh_muc'];

        $sqlDanhMuc = "SELECT * FROM danh_muc
        WHERE id_danh_muc = '$idDanhMuc'
        AND id_nguoi_dung = '$idNguoiDung'";

        $ketQuaDanhMuc = mysqli_query($conn, $sqlDanhMuc);

        if(mysqli_num_rows($ketQuaDanhMuc) > 0){
            $danhMuc = mysqli_fetch_assoc($ketQuaDanhMuc);

            if($danhMuc['loai'] == 'Thu nhập'){
                $thuNhapTheoThang[$thangGiaoDich - 1] =
                $thuNhapTheoThang[$thangGiaoDich - 1] + $row['so_tien'];
            }
            else if($danhMuc['loai'] == 'Chi tiêu'){
                $chiTieuTheoThang[$thangGiaoDich - 1] =
                $chiTieuTheoThang[$thangGiaoDich - 1] + $row['so_tien'];
            }
        }
    }

    $sqlGiaoDich = "SELECT * FROM giao_dich
    WHERE id_nguoi_dung = '$idNguoiDung'
    ORDER BY ngay_giao_dich DESC";

    $ketQuaGiaoDich = mysqli_query($conn, $sqlGiaoDich);
?>


<style>
    .loi-chao {
        margin-bottom: 10px;
    }

    .loi-chao h1 {
        color: #126443;
        margin-top: 5px;
        margin-bottom: 8px;
    }

    .loi-chao p {
        color: #666666;
        margin-top: 5px;
    }

    .cac-o-thong-ke {
        display: flex;
        margin-bottom: 15px;
        gap: 15px;
    }

    .o-thong-ke {
        flex: 1;
        min-width: 0;
        padding: 12px;
        background-color: white;
        border-radius: 10px;
    }

    .o-thong-ke p {
        color: #666666;
        margin-top: 5px;
    }

    .o-thong-ke h2 {
        color: #126443;
        font-size: 20px;
    }

    .khu-vuc-thong-ke {
        display: flex;
        margin-top: 50px;
        margin-bottom: 12px;
        gap: 15px;
        height: 300px;
    }

    .bieu-do {
        width: 60%;
        min-width: 0;
        padding: 12px;
        background-color: white;
        border-radius: 10px;
        box-sizing: border-box;
    }

    .bieu-do h2,
    .giao-dich h2 {
        font-size: 19px;
        margin-top: 5px;
        margin-bottom: 12px;
    }

    .bieu-do canvas {
        max-height: 235px;
    }

    .giao-dich {
        width: 40%;
        min-width: 0;
        padding: 12px;
        background-color: white;
        border-radius: 10px;
        box-sizing: border-box;
    }

    .giao-dich table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .giao-dich th,
    .giao-dich td {
        border-bottom: 1px solid #dddddd;
        padding: 8px 4px;
        text-align: left;
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .giao-dich th {
        color: #126443;
        background-color: #e8f5e9;
    }
</style>

<div class="loi-chao">
    <h1>Xin chào, <?php echo $taiKhoan['ho_ten'] ?>!</h1>
    <p>Chào mừng bạn quay trở lại với FinTrack.</p>
</div>

<div class="cac-o-thong-ke">
    <div class="o-thong-ke">
        <p>Tổng thu nhập tháng này</p>
        <h2><?php echo number_format($tongThuNhap, 0, ',', '.') ?> VNĐ</h2>
    </div>

    <div class="o-thong-ke">
        <p>Tổng chi tiêu tháng này</p>
        <h2><?php echo number_format($tongChiTieu, 0, ',', '.') ?> VNĐ</h2>
    </div>

    <div class="o-thong-ke">
        <p>Số dư tháng này</p>
        <h2><?php echo number_format($soDu, 0, ',', '.') ?> VNĐ</h2>
    </div>
</div>

<div class="khu-vuc-thong-ke">

    <div class="bieu-do">
        <h2>Thống kê thu chi theo tháng</h2>
        <canvas id="bieuDoThuChi"></canvas>
    </div>

    <div class="giao-dich">
        <h2>Giao dịch gần đây</h2>

        <table>
            <tr>
                <th>Danh mục</th>
                <th>Số tiền</th>
                <th>Ngày</th>
            </tr>

            <?php
                $stt = 0;

                while($row = mysqli_fetch_assoc($ketQuaGiaoDich)){
                    if($stt < 5){
                        $idDanhMuc = $row['id_danh_muc'];

                        $sqlDanhMuc = "SELECT * FROM danh_muc
                        WHERE id_danh_muc = '$idDanhMuc'
                        AND id_nguoi_dung = '$idNguoiDung'";

                        $ketQuaDanhMuc = mysqli_query($conn, $sqlDanhMuc);

                        if(mysqli_num_rows($ketQuaDanhMuc) > 0){
                            $danhMuc = mysqli_fetch_assoc($ketQuaDanhMuc);
            ?>

            <tr>
                <td><?php echo $danhMuc['ten_danh_muc'] ?></td>
                <td><?php echo number_format($row['so_tien'], 0, ',', '.') ?> VNĐ</td>
                <td><?php echo $row['ngay_giao_dich'] ?></td>
            </tr>

            <?php
                        }
                        $stt++;
                    }
                }
            ?>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('bieuDoThuChi');

    new Chart(ctx, {
        type: 'line',

        data: {
            labels: [
                'Tháng 1',
                'Tháng 2',
                'Tháng 3',
                'Tháng 4',
                'Tháng 5',
                'Tháng 6',
                'Tháng 7',
                'Tháng 8',
                'Tháng 9',
                'Tháng 10',
                'Tháng 11',
                'Tháng 12'
            ],

            datasets: [
                {
                    label: 'Thu nhập',
                    data: <?php echo json_encode($thuNhapTheoThang); ?>,
                    borderColor: 'green',
                    backgroundColor: 'green',
                    tension: 0.3
                },

                {
                    label: 'Chi tiêu',
                    data: <?php echo json_encode($chiTieuTheoThang); ?>,
                    borderColor: 'red',
                    backgroundColor: 'red',
                    tension: 0.3
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
