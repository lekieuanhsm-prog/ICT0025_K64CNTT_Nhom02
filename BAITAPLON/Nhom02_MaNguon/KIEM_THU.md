# KẾT QUẢ KIỂM THỬ (TEST CASES) – CONTACTPRO CRM

| Mã TC | Chức năng | Dữ liệu / Thao tác | Kết quả mong đợi | Kết quả thực tế | Trạng thái |
| :--- | :--- | :--- | :--- | :--- | :--- |
| TC01 | Dữ liệu rỗng | Để trống Họ tên hoặc SĐT ở `contact_form.php` | Chặn lưu, hiển thị thông báo lỗi | Đúng như mong đợi | Đạt |
| TC02 | Dữ liệu sai | Nhập SĐT `12345`, email `abc@`, ngày sinh tương lai | Báo lỗi định dạng cụ thể | Đúng như mong đợi | Đạt |
| TC03 | Trùng dữ liệu | Thêm liên hệ trùng SĐT đã có | Báo lỗi trùng SĐT | Đúng như mong đợi | Đạt |
| TC04 | Bảo mật CSRF | Gửi POST thiếu hoặc sai `csrf_token` | Máy chủ chặn mã 403 | Đúng như mong đợi | Đạt |
| TC05 | Phân quyền | Đăng nhập User (`kieuanh`), mở `admin_users.php` | Máy chủ từ chối 403 Forbidden | Đúng như mong đợi | Đạt |
| TC06 | AJAX Yêu thích | Bấm ngôi sao yêu thích trong `contacts.php` | Đổi trạng thái tức thì không reload | Đúng như mong đợi | Đạt |
| TC07 | CSV UTF-8 | Xuất CSV mở trên Excel; nhập `mau_danh_ba.csv` | Không lỗi font, thêm mới & bỏ qua trùng | Đúng như mong đợi | Đạt |
| TC08 | Responsive | Mở trên điện thoại (màn hình < 768px) | Menu thu gọn nút hamburger, bảng cuộn ngang | Đúng như mong đợi | Đạt |
