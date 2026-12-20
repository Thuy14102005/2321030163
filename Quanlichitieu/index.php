<?php
    include('connect.php');
    session_start();

    if(!isset($_SESSION['dangNhapThanhCong']) || $_SESSION['dangNhapThanhCong'] != "sucses"){
        header('location: dangnhap.php');
        exit();
    }

    if(isset($_GET['trang']) && $_GET['trang'] == "dangxuat"){
        session_destroy();
        header('location: dangnhap.php');
        exit();
    }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>FinTrack</title>

    <style>
        body {
            margin: 0px;
            font-family: Arial;
            background-color: #f5f8f6;
        }

        .bo-cuc {
            display: flex;
            height: 100vh;
        }

        .khoi-trai {
            width: 15%;
            height: 100vh;
            padding: 20px;
            background-color: #126443;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .logo p {
            font-size: 13px;
            font-weight: normal;
        }

        ul {
            margin: 0px;
            padding: 0px;
        }

        li {
            list-style: none;
            padding: 15px;
            margin-bottom: 10px;
        }

        a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #b7e4c7;
        }

        .khoi_phai {
            width: 85%;
            height: 100vh;
            padding: 25px;
            background-color: #f5f8f6;
            box-sizing: border-box;
            overflow: hidden;
        }

        .thanh-tren {
            background-color: white;
            padding: 20px;
            text-align: right;
            margin-bottom: 25px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <div class="bo-cuc">

        <div class="khoi-trai">

            <div class="logo">
                🍃 FinTrack
                <p>Quản lý tài chính thông minh</p>
            </div>

            <ul>
                <li>
                    <a href="index.php?trang=tongquan">Tổng quan</a>
                </li>

                <li>
                    <a href="index.php?trang=quanlichitieu">Quản lý chi tiêu</a>
                </li>

                <li>
                    <a href="index.php?trang=quanlithunhap">Quản lý thu nhập</a>
                </li>

                <li>
                    <a href="index.php?trang=thongketheothang">Thống kê theo tháng</a>
                </li>

                <li>
                    <a href="index.php?trang=taikhoancuatoi">Tài khoản của tôi</a>
                </li>

                <li>
                    <a href="index.php?trang=dangxuat">Đăng xuất</a>
                </li>
            </ul>

        </div>

        <div class="khoi_phai">

            <div class="thanh-tren">
                FinTrack | Quản lý tài chính cá nhân
            </div>

            <?php
                if(isset($_GET['trang'])){

                    switch($_GET['trang']){

                        case "tongquan":
                            include("tongquan.php");
                            break;

                        case "quanlichitieu":
                            include("quanlichitieu.php");
                            break;

                        case "quanlithunhap":
                            include("quanlithunhap.php");
                            break;

                        case "thongketheothang":
                            include("thongketheothang.php");
                            break;

                        case "taikhoancuatoi":
                            include("taikhoancuatoi.php");
                            break;

                        case "themthunhap":
                            include("themthunhap.php");
                            break;

                        case "capnhatthunhap":
                            include("capnhatthunhap.php");
                            break;

                        case "xoakhoanthu":
                            include("xoakhoanthu.php");
                            break;

                        case "themkhoanchi":
                            include("themkhoanchi.php");
                            break;

                        case "capnhatkhoanchi":
                            include("capnhatkhoanchi.php");
                            break;

                        case "xoachitieu":
                            include("xoachitieu.php");
                            break;

                        case "themmoitaikhoan":
                            include("themmoitaikhoan.php");
                            break;

                        case "capnhattaikhoan":
                            include("capnhattaikhoan.php");
                            break;

                        case "xoataikhoan":
                            include("xoataikhoan.php");
                            break;

                        default:
                            echo "Không tìm thấy trang!";
                            break;
                    }

                } else {
                    include("Tongquan.php");
                }
            ?>

        </div>

    </div>

</body>
</html>
