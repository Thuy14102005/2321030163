-- BẢNG 1: NGƯỜI DÙNG
CREATE TABLE nguoi_dung (
    id_nguoi_dung INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,
    ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- BẢNG 2: DANH MỤC
CREATE TABLE danh_muc (
    id_danh_muc INT AUTO_INCREMENT PRIMARY KEY,
    ten_danh_muc VARCHAR(100) NOT NULL,
    loai VARCHAR(10) NOT NULL
);

-- BẢNG 3: GIAO DỊCH
CREATE TABLE giao_dich (
    id_giao_dich INT AUTO_INCREMENT PRIMARY KEY,
    id_nguoi_dung INT NOT NULL,
    id_danh_muc INT NOT NULL,
    loai VARCHAR(10) NOT NULL,
    so_tien DECIMAL(15,2) NOT NULL,
    ngay_giao_dich DATE NOT NULL,
    noi_dung VARCHAR(255),
    ghi_chu TEXT,

    FOREIGN KEY (id_nguoi_dung)
    REFERENCES nguoi_dung(id_nguoi_dung),

    FOREIGN KEY (id_danh_muc)
    REFERENCES danh_muc(id_danh_muc)
);
