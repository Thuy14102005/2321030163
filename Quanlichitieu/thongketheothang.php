<?php
    $idNguoiDung = $_SESSION['id_nguoi_dung'];

    $nam = "";
    $thang = "";

    $tongThuNhap = 0;
    $tongChiTieu = 0;

    if(isset($_POST['nam'])){
        $nam = $_POST['nam'];
    }

    if(isset($_POST['thang'])){
        $thang = $_POST['thang'];
    }

    if(!empty($nam) && !empty($thang)){

        $ngayCuoi = 31;

        if($thang == "02"){
            $ngayCuoi = 28;
        }
        else if($thang == "04" || $thang == "06" || $thang == "09" || $thang == "11"){
            $ngayCuoi = 30;
        }

        $sql = "SELECT * FROM giao_dich
        WHERE id_nguoi_dung = '$idNguoiDung'";

        $ketQua = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_assoc($ketQua)){

            $idDanhMuc = $row['id_danh_muc'];

            $sqlDanhMuc = "SELECT * FROM danh_muc
            WHERE id_danh_muc = '$idDanhMuc'
            AND id_nguoi_dung = '$idNguoiDung'";

            $ketQuaDanhMuc = mysqli_query($conn, $sqlDanhMuc);

            if(mysqli_num_rows($ketQuaDanhMuc) > 0){

                $danhMuc = mysqli_fetch_assoc($ketQuaDanhMuc);

                if($row['ngay_giao_dich'] >= "$nam-$thang-01"
                && $row['ngay_giao_dich'] <= "$nam-$thang-$ngayCuoi"){

                    if($danhMuc['loai'] == 'Thu nhập'){
                        $tongThuNhap = $tongThuNhap + $row['so_tien'];
                    }
                    else if($danhMuc['loai'] == 'Chi tiêu'){
                        $tongChiTieu = $tongChiTieu + $row['so_tien'];
                    }
                }
            }
        }

        $soDu = $tongThuNhap - $tongChiTieu;
    }
?>

<style>
    body{
        margin: 20px;
    }
    .tieu-de-thong-ke {
        color: #126443;
        margin-bottom: 10px;
    }

    .mo-ta-thong-ke {
        color: #666666;
        margin-bottom: 20px;
    }

    .khu-vuc-thong-ke {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #eeeeee;
        margin-bottom: 20px;
    }

    .chon-thang {
        margin-bottom: 25px;
    }

    .chon-thang .form-group {
        display: inline-block;
        width: 48%;
        margin-bottom: 15px;
        vertical-align: top;
    }

    .chon-thang label {
        display: block;
        margin-bottom: 10px;
    }

    .chon-thang select {
        padding: 12px;
        width: 100%;
        border: 1px solid #dddddd;
        border-radius: 8px;
        box-sizing: border-box;
    }

    .chon-thang button {
        background-color: #126443;
        color: white;
        padding: 14px;
        border: none;
        border-radius: 8px;
        width: 100%;
        margin-top: 5px;
        font-size: 16px;
        cursor: pointer;
    }

    .tong-thu-nhap {
        color: green;
    }

    .tong-chi-tieu {
        color: red;
    }

    .so-du {
        color: #126443;
    }

    .ket-qua-thong-ke {
        margin-top: 25px;
    }

    .ket-qua-thong-ke h3 {
        margin-top: 20px;
        margin-bottom: 10px;
    }

</style>

<h1 class="tieu-de-thong-ke">Thống kê theo tháng</h1>

<p class="mo-ta-thong-ke">
    Theo dõi tình hình thu nhập và chi tiêu của bạn theo từng tháng.
</p>

<div class="khu-vuc-thong-ke">

    <h3>Chọn thời gian thống kê</h3>

    <form action="index.php?trang=thongketheothang" method="POST">

        <div class="chon-thang">

            <div class="form-group">

                <label>Chọn năm</label>

                <select name="nam" required>

                    <option value="">-- Chọn năm --</option>

                    <option value="2026" <?php if($nam == "2026"){ echo "selected"; } ?>>2026</option>

                    <option value="2027" <?php if($nam == "2027"){ echo "selected"; } ?>>2027</option>

                    <option value="2028" <?php if($nam == "2028"){ echo "selected"; } ?>>2028</option>

                    <option value="2029" <?php if($nam == "2029"){ echo "selected"; } ?>>2029</option>

                    <option value="2030" <?php if($nam == "2030"){ echo "selected"; } ?>>2030</option>

                </select>

            </div>

            <div class="form-group">

                <label>Chọn tháng</label>

                <select name="thang" required>

                    <option value="">-- Chọn tháng --</option>

                    <option value="01" <?php if($thang == "01"){ echo "selected"; } ?>>Tháng 1</option>

                    <option value="02" <?php if($thang == "02"){ echo "selected"; } ?>>Tháng 2</option>

                    <option value="03" <?php if($thang == "03"){ echo "selected"; } ?>>Tháng 3</option>

                    <option value="04" <?php if($thang == "04"){ echo "selected"; } ?>>Tháng 4</option>

                    <option value="05" <?php if($thang == "05"){ echo "selected"; } ?>>Tháng 5</option>

                    <option value="06" <?php if($thang == "06"){ echo "selected"; } ?>>Tháng 6</option>

                    <option value="07" <?php if($thang == "07"){ echo "selected"; } ?>>Tháng 7</option>

                    <option value="08" <?php if($thang == "08"){ echo "selected"; } ?>>Tháng 8</option>

                    <option value="09" <?php if($thang == "09"){ echo "selected"; } ?>>Tháng 9</option>

                    <option value="10" <?php if($thang == "10"){ echo "selected"; } ?>>Tháng 10</option>

                    <option value="11" <?php if($thang == "11"){ echo "selected"; } ?>>Tháng 11</option>

                    <option value="12" <?php if($thang == "12"){ echo "selected"; } ?>>Tháng 12</option>

                </select>
            </div>
            <button type="submit">Thống kê</button>

        </div>

    </form>

    <?php
    if(!empty($nam) && !empty($thang)){
    ?>
        <div class="ket-qua-thong-ke">
            <h3>
                Tổng thu nhập tháng <?php echo (int)$thang; ?>
                năm <?php echo $nam; ?>:
            </h3>

            <h2 class="tong-thu-nhap">
                <?php echo $tongThuNhap; ?> VNĐ
            </h2>

            <h3>
                Tổng chi tiêu tháng <?php echo (int)$thang; ?>
                năm <?php echo $nam; ?>:
            </h3>

            <h2 class="tong-chi-tieu">
                <?php echo $tongChiTieu; ?> VNĐ
            </h2>

            <h3>
                Số dư tháng <?php echo (int)$thang; ?>
                năm <?php echo $nam; ?>:
            </h3>

            <h2 class="so-du">
                <?php echo $soDu; ?> VNĐ
            </h2>
        </div>
    <?php
    }
    ?>
</div>
