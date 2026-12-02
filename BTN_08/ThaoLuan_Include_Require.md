# KẾT QUẢ THẢO LUẬN: INCLUDE, REQUIRE & TÁCH MODULES TRONG PHP

- **Học phần:** Lập trình ứng dụng Web (ICT0025) – Lớp K64CNTT
- **Nhóm:** Nhóm 02
- **Đề tài:** Hệ thống Sổ địa chỉ – Danh bạ liên hệ trực tuyến

---

## 1. Phân biệt `include`, `require`, `include_once`, `require_once`

| Lệnh | Khi thiếu tệp | Số lần nạp | Dùng khi nào? |
| :--- | :--- | :--- | :--- |
| **`include`** | Báo cảnh báo (`Warning`) và **vẫn chạy tiếp** code bên dưới. | Nạp lại mỗi lần gọi. | Nhúng phần giao diện phụ, thiếu cũng không làm sập cả trang. |
| **`require`** | Báo lỗi nghiêm trọng (`Fatal Error`) và **dừng ngay chương trình**. | Nạp lại mỗi lần gọi. | Nhúng tệp xử lý bắt buộc (như mẫu dòng trong vòng lặp). |
| **`include_once`** | Giống `include` (cảnh báo và chạy tiếp). | Chỉ nạp **1 lần duy nhất**. | Nhúng giao diện dùng chung (`header.php`, `footer.php`, `delete_modal.php`) để không bị lặp. |
| **`require_once`** | Giống `require` (lỗi nghiêm trọng và dừng ngay). | Chỉ nạp **1 lần duy nhất**. | Nhúng tệp lõi bắt buộc (`db.php`, `functions.php`) để tránh lỗi khai báo trùng hàm. |

---

## 2. Áp dụng thực tế vào Project của Nhóm 02

Nhóm đã tách mã nguồn thành các module riêng biệt cho gọn và dễ sửa lỗi:

* **Dùng `require_once` cho tệp lõi (`db.php`, `functions.php`):**
  * Trong `functions.php` gọi `require_once __DIR__ . '/db.php';` và ở đầu mọi trang chức năng (`index.php`, `contact_form.php`, `contact_view.php`, `groups.php`...) đều gọi `require_once 'functions.php';`.
  * **Lý do:** Nếu mất kết nối CSDL hoặc thiếu hàm dùng chung thì hệ thống không thể chạy tiếp được, phải dừng ngay; đồng thời `_once` tránh lỗi khai báo trùng hàm khi gọi nhiều nơi.
* **Dùng `include` cho giao diện khung (`header.php`, `footer.php`, `delete_modal.php`):**
  * Tách phần thanh menu trên cùng (`header.php`), chân trang (`footer.php`) và hộp thoại xác nhận xóa (`delete_modal.php`) ra tệp riêng rồi nhúng vào các trang để không phải viết lại code HTML nhiều lần.
  * **Lỗi thực tế đã gặp và sửa:** Nhóm từng viết nhầm 2 dòng `include 'footer.php';` ở cuối `index.php` và `contact_view.php` làm chân trang hiện lặp 2 lần, sau đó đã xóa dòng thừa để giao diện chuẩn lại.
