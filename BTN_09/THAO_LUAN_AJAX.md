# KẾT QUẢ THẢO LUẬN: KỸ THUẬT AJAX & ÁP DỤNG VÀO PROJECT NHÓM 02

- **Học phần:** Lập trình ứng dụng Web (ICT0025) – Lớp K64CNTT
- **Nhóm:** Nhóm 02
- **Đề tài:** Hệ thống Sổ địa chỉ – Danh bạ liên hệ trực tuyến

---

## 1. AJAX là gì và hoạt động như thế nào?

**AJAX** (*Asynchronous JavaScript and XML*) là kỹ thuật giúp trình duyệt gửi yêu cầu và nhận dữ liệu từ máy chủ **chạy ngầm** mà **không cần tải lại (reload) toàn bộ trang web**.

* **So sánh luồng truyền thống và luồng AJAX:**
  * **Gửi form truyền thống (`<form method="POST">`):** Trình duyệt gửi dữ liệu $
ightarrow$ Server xử lý và trả về cả trang HTML mới $
ightarrow$ Trình duyệt xóa trắng và vẽ lại toàn bộ trang (gây nháy trang, mất vị trí đang cuộn).
  * **Tương tác qua AJAX (`fetch()` API):** JavaScript chặn sự kiện tải lại trang (`e.preventDefault()`) $
ightarrow$ Gửi ngầm dữ liệu (`FormData` hoặc `JSON`) sang một endpoint PHP $
ightarrow$ Server xử lý CSDL và trả về chuỗi **JSON** gọn nhẹ $
ightarrow$ JavaScript cập nhật đúng phần giao diện (DOM) bị thay đổi ngay tại chỗ.

---

## 2. Áp dụng thực tế vào Project của Nhóm 02

Trong dự án **Sổ địa chỉ – Danh bạ liên hệ**, nhóm đã áp dụng AJAX cho chức năng **Bật/tắt đánh dấu Yêu thích** ngay trên danh sách liên hệ (`index.php`):

1. **Phía trình duyệt (`app.js` & `index.php`):**
   * Gắn lớp `.js-ajax-fav` cho biểu mẫu ngôi sao yêu thích trên từng dòng liên hệ.
   * Khi người dùng bấm vào nút ngôi sao, `app.js` dùng `e.preventDefault()` để chặn tải lại trang, đóng gói `id` liên hệ cùng mã bảo mật `csrf` vào `FormData` và gửi bất đồng bộ bằng `fetch('ajax_favorite.php', { method: 'POST', body: formData })`.
   * Khi nhận phản hồi JSON thành công (`data.ok === true`), JavaScript tự động đổi biểu tượng ngôi sao (`bi-star` $\leftrightarrow$ `bi-star-fill`) và cập nhật ngay con số trên thẻ thống kê **Yêu thích** (`#stat-yeu-thich`) ở đầu trang.
   * Trường hợp mất mạng hoặc lỗi JavaScript, biểu mẫu vẫn tự động fallback về `form.submit()` truyền thống để đảm bảo chức năng luôn hoạt động.

2. **Phía máy chủ (`ajax_favorite.php`):**
   * Khai báo tiêu đề phản hồi chuẩn JSON: `header('Content-Type: application/json; charset=utf-8');`.
   * Kiểm tra phiên đăng nhập (`$_SESSION['uid']`) và đối chiếu mã chống giả mạo (`hash_equals($_SESSION['csrf'], $_POST['csrf'])`).
   * Thực thi truy vấn có tham số: `UPDATE lien_he SET yeu_thich = 1 - yeu_thich WHERE id = :id AND id_nguoi_dung = :u` (đảm bảo người dùng chỉ đổi trạng thái liên hệ của chính mình).
   * Trả về kết quả JSON gồm trạng thái mới và tổng số liên hệ yêu thích:
     ```json
     {
       "ok": true,
       "yeu_thich": 1,
       "tong_yt": 4
     }
     ```
