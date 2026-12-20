-- CƠ SỞ DỮ LIỆU QUẢN LÝ DANH BẠ NÂNG CAO (8 BẢNG)

-- 1. Bảng Người dùng
CREATE TABLE nguoi_dung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,
    ho_ten VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    avatar VARCHAR(255) DEFAULT 'default-avatar.png',
    vai_tro ENUM('admin', 'user') DEFAULT 'user',
    trang_thai TINYINT(1) DEFAULT 1 COMMENT '1: Hoạt động, 0: Bị khóa',
    lan_dang_nhap_cuoi DATETIME NULL,
    ngay_tao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Bảng Nhóm liên hệ
CREATE TABLE nhom_lien_he (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoi_dung_id INT NOT NULL,
    ten_nhom VARCHAR(100) NOT NULL,
    mo_ta TEXT,
    mau_sac VARCHAR(20) DEFAULT '#0d6efd',
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
);

-- 3. Bảng Liên hệ
CREATE TABLE lien_he (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoi_dung_id INT NOT NULL,
    nhom_id INT NULL,
    ho_ten VARCHAR(100) NOT NULL,
    so_dien_thoai VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    cong_ty VARCHAR(150),
    chuc_vu VARCHAR(100),
    ngay_sinh DATE NULL,
    dia_chi TEXT,
    anh_dai_dien VARCHAR(255) DEFAULT 'contact-default.png',
    yeu_thich TINYINT(1) DEFAULT 0,
    da_xoa TINYINT(1) DEFAULT 0,
    ngay_xoa DATETIME NULL,
    ngay_tao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE,
    FOREIGN KEY (nhom_id) REFERENCES nhom_lien_he(id) ON DELETE SET NULL
);

-- 4. Bảng Thẻ (Tags)
CREATE TABLE the_tag (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoi_dung_id INT NOT NULL,
    ten_the VARCHAR(50) NOT NULL,
    mau_the VARCHAR(20) DEFAULT '#6c757d',
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
);

-- 5. Bảng Trung gian Liên hệ - Thẻ (N-N)
CREATE TABLE lien_he_tag (
    lien_he_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (lien_he_id, tag_id),
    FOREIGN KEY (lien_he_id) REFERENCES lien_he(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES the_tag(id) ON DELETE CASCADE
);

-- 6. Bảng Lịch sử tương tác & Ghi chú
CREATE TABLE lich_su_tuong_tac (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lien_he_id INT NOT NULL,
    nguoi_dung_id INT NOT NULL,
    loai_tuong_tac ENUM('Cuộc gọi', 'Gặp mặt', 'Email', 'Ghi chú') DEFAULT 'Ghi chú',
    noi_dung TEXT NOT NULL,
    thoi_gian_tuong_tac DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lien_he_id) REFERENCES lien_he(id) ON DELETE CASCADE,
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
);

-- 7. Bảng Nhắc nhở / Lịch hẹn
CREATE TABLE nhac_nho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoi_dung_id INT NOT NULL,
    lien_he_id INT NULL,
    tieu_de VARCHAR(200) NOT NULL,
    thoi_gian_nhac DATETIME NOT NULL,
    trang_thai ENUM('Chưa xong', 'Đã xong') DEFAULT 'Chưa xong',
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE,
    FOREIGN KEY (lien_he_id) REFERENCES lien_he(id) ON DELETE SET NULL
);

-- 8. Bảng Nhật ký hệ thống (Audit Log)
CREATE TABLE nhat_ky_he_thong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoi_dung_id INT NULL,
    hanh_dong VARCHAR(100) NOT NULL,
    chi_tiet TEXT,
    dia_chi_ip VARCHAR(45),
    thoi_gian TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE SET NULL
);

-- =============================================
-- DỮ LIỆU MẪU (Mật khẩu mặc định: 123456)
-- =============================================
INSERT INTO nguoi_dung (id, ten_dang_nhap, mat_khau, ho_ten, email, vai_tro, trang_thai) VALUES
(1, 'admin', '$2y$12$HlCxbqeidKwo319/yGgKquJjU7SUr8EH1ZMWzMXxRzoQMQGiP4nzK', 'Quản Trị Viên', 'admin@danhba.vn', 'admin', 1),
(2, 'kieuanh', '$2y$12$HlCxbqeidKwo319/yGgKquJjU7SUr8EH1ZMWzMXxRzoQMQGiP4nzK', 'Lê Thị Kiều Anh', 'kieuanh@utb.edu.vn', 'user', 1);

INSERT INTO nhom_lien_he (id, nguoi_dung_id, ten_nhom, mo_ta, mau_sac) VALUES
(1, 1, 'Công việc', 'Đồng nghiệp, giảng viên và đối tác dự án', '#0d6efd'),
(2, 1, 'Gia đình', 'Người thân trong gia đình', '#198754'),
(3, 1, 'Bạn bè đại học', 'Nhóm bạn lớp Công nghệ thông tin', '#fd7e14'),
(4, 2, 'Nhóm Đồ Án', 'Thành viên nhóm phát triển web PHP', '#6f42c1'),
(5, 2, 'Gia đình & Người thân', 'Liên hệ gia đình ở Sơn La', '#198754');

INSERT INTO lien_he (id, nguoi_dung_id, nhom_id, ho_ten, so_dien_thoai, email, cong_ty, chuc_vu, ngay_sinh, dia_chi, yeu_thich, da_xoa) VALUES
(1, 1, 1, 'Nguyễn Văn Hải', '0912345678', 'hai.nv@utb.edu.vn', 'Trường ĐH Tây Bắc', 'Giảng viên hướng dẫn', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'Tổ 2, P. Quyết Tâm, TP. Sơn La', 1, 0),
(2, 1, 3, 'Quàng Thị Mai Lan', '0987654321', 'mailan@gmail.com', 'Lớp K64 CNTT', 'Nhóm trưởng', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'TP. Sơn La, Sơn La', 1, 0),
(3, 1, 3, 'Bùi Quang Huy', '0383112233', 'quanghuy@gmail.com', 'Lớp K64 CNTT', 'Lập trình viên Backend', '2004-08-15', 'Mộc Châu, Sơn La', 0, 0),
(4, 1, 2, 'Lê Văn Minh', '0977889900', 'minhle@gmail.com', 'Công ty Điện lực', 'Kỹ sư', '1978-05-20', 'Sông Mã, Sơn La', 1, 0),
(5, 1, 1, 'Trần Thị Thu Hà', '0905123456', 'thuhatech@company.vn', 'FPT Software', 'HR Manager', '1992-11-12', 'Cầu Giấy, Hà Nội', 0, 0),
(6, 1, 3, 'Liên hệ trùng số test', '0987654321', 'duplicate@test.vn', 'Test Corp', 'Tester', NULL, 'Sơn La', 0, 0),
(7, 1, 1, 'Khách hàng cũ (Đã xóa)', '0944556677', 'oldclient@mail.com', 'VNPT', 'Chuyên viên', '1990-01-01', 'Hà Nội', 0, 1);

INSERT INTO the_tag (id, nguoi_dung_id, ten_the, mau_the) VALUES
(1, 1, 'VIP', '#dc3545'),
(2, 1, 'Ưu tiên', '#ffc107'),
(3, 1, 'Đồ án PHP', '#0dcaf0'),
(4, 1, 'Tuyển dụng', '#198754');

INSERT INTO lien_he_tag (lien_he_id, tag_id) VALUES
(1, 1), (1, 3),
(2, 2), (2, 3),
(3, 3),
(5, 1), (5, 4);

INSERT INTO lich_su_tuong_tac (lien_he_id, nguoi_dung_id, loai_tuong_tac, noi_dung, thoi_gian_tuong_tac) VALUES
(1, 1, 'Gặp mặt', 'Trao đổi về cấu trúc CSDL 8 bảng và phân quyền hệ thống.', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 1, 'Email', 'Gửi file báo cáo tiến độ tuần 3 và link GitHub.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 1, 'Cuộc gọi', 'Thống nhất giao diện Dashboard và chức năng Import/Export CSV.', NOW());

INSERT INTO nhac_nho (nguoi_dung_id, lien_he_id, tieu_de, thoi_gian_nhac, trang_thai) VALUES
(1, 1, 'Nộp bản demo hoàn chỉnh cho thầy Hải', DATE_ADD(NOW(), INTERVAL 1 DAY), 'Chưa xong'),
(1, 2, 'Chúc mừng sinh nhật Mai Lan', DATE_ADD(NOW(), INTERVAL 5 DAY), 'Chưa xong'),
(1, 5, 'Gửi CV ứng tuyển thực tập', DATE_SUB(NOW(), INTERVAL 1 DAY), 'Đã xong');

INSERT INTO nhat_ky_he_thong (nguoi_dung_id, hanh_dong, chi_tiet, dia_chi_ip) VALUES
(1, 'Khởi tạo hệ thống', 'Tạo dữ liệu mẫu ban đầu cho 8 bảng CSDL', '127.0.0.1');
