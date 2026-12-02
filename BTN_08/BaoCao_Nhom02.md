# BÁO CÁO TIẾN ĐỘ PROJECT & KẾT QUẢ THẢO LUẬN (BTN_08)

- **Nhóm:** Nhóm 02 – Lớp K64CNTT
- **Đề tài:** Hệ thống Sổ địa chỉ – Danh bạ liên hệ trực tuyến
- **Presenter:** Bùi Quang Huy
- **Thành viên:** Lê Thị Kiều Anh, Bùi Quang Huy, Phin Sạ Vẳn, Seng su Li

---

## 1. Kết quả đã đạt được của nhóm tính tới thời điểm này
Nhóm đã hoàn thiện **17 tệp mã nguồn và CSDL** chạy ổn định trên XAMPP:
* **CSDL (`so_dia_chi_danh_ba.sql`):** 4 bảng MySQL InnoDB (`nguoi_dung`, `nhom_lien_he`, `lien_he`, `quan_he`), có khóa ngoại, chống trùng SĐT và kiểm tra quan hệ hai chiều.
* **Chức năng chính:** Đăng ký, đăng nhập (bằng mật khẩu), thêm/xem/sửa/xóa liên hệ (có hộp thoại xác nhận xóa bật tại chỗ bằng Bootstrap Modal), bật/tắt yêu thích, tìm kiếm – lọc – phân trang, nhắc sinh nhật trong tháng, quản lý nhóm và kết nối quan hệ giữa các liên hệ.

---

## 2. Kết quả thảo luận của buổi học
* Hiểu rõ sự khác nhau giữa `include` và `require`: `require` dừng ngay chương trình khi thiếu tệp, còn `include` chỉ cảnh báo và chạy tiếp; thêm hậu tố `_once` để đảm bảo tệp chỉ được nạp duy nhất 1 lần.
* Áp dụng vào bài của nhóm bằng cách tách các phần dùng chung thành module riêng: dùng `require_once` cho `db.php` và `functions.php`; dùng `include` cho phần giao diện `header.php`, `footer.php` và `delete_modal.php`.

