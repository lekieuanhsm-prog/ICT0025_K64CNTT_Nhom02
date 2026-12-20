# ContactPro CRM – Hệ thống Quản lý Danh bạ & Tương tác (Nhóm 02 – K64CNTT)

## 1. Thành viên thực hiện
* Lê Thị Kiều Anh (`2023A0832`) – Nhóm trưởng
* Bùi Quang Huy (`2023A0880`) – Thành viên
* Phin Sạ Vẳn (`2023AN072`) – Thành viên
* Sẻng Sụ Lị (`2023AN068`) – Thành viên

## 2. Cấu trúc CSDL (8 bảng MySQL InnoDB)
1. `nguoi_dung`
2. `nhom_lien_he`
3. `lien_he`
4. `the_tag`
5. `lien_he_tag`
6. `lich_su_tuong_tac`
7. `nhac_nho`
8. `nhat_ky_he_thong`

## 3. Cài đặt & Triển khai
1. Import file `database.sql` vào MySQL/phpMyAdmin.
2. Sao chép `config/database.example.php` thành `config/database.php` và điền thông số kết nối.
3. Chạy trên XAMPP hoặc tải toàn bộ file lên thư mục `htdocs/` của Hosting PHP/MySQL/HTTPS (ví dụ: InfinityFree).
4. Tài khoản thử nghiệm (mật khẩu gửi riêng cho giảng viên qua kênh hướng dẫn).
