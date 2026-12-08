# BÁO CÁO TIẾN ĐỘ PROJECT & KẾT QUẢ THẢO LUẬN BUỔI HỌC (BTN_09)

- **Nhóm:** Nhóm 02 – Lớp K64CNTT
- **Đề tài:** Hệ thống Sổ địa chỉ – Danh bạ liên hệ trực tuyến
- **Presenter:** Lê Thị Kiều Anh | **Supporter:** Bùi Quang Huy
- **Thành viên:** Lê Thị Kiều Anh, Bùi Quang Huy, Phin Sạ Vẳn, Seng su Li

---

## 1. Kết quả đã đạt được của nhóm tính tới thời điểm này
Nhóm 02 đã hoàn thiện trọn bộ **26 tệp mã nguồn, CSDL và tài liệu dự án** đáp ứng đầy đủ các tiêu chí cuối kỳ:
* **Nghiệp vụ & CSDL (`database.sql`):** 4 bảng MySQL InnoDB (`nguoi_dung`, `nhom_lien_he`, `lien_he`, `quan_he`), đầy đủ CRUD liên hệ, upload ảnh đại diện (`JPG/PNG/WEBP ≤ 2MB`), tìm kiếm/lọc/phân trang, nhắc sinh nhật trong tháng, quản lý nhóm và kết nối quan hệ hai chiều.
* **Tương tác AJAX (`ajax_favorite.php`, `app.js`):** Hoàn thiện chức năng bật/tắt ngôi sao yêu thích tức thì qua `fetch()` API và JSON mà không tải lại toàn trang.
* **Phân quyền & Nhập/Xuất CSV (`users.php`, `csv.php`, `mau_danh_ba.csv`):** Phân tách 2 vai trò `admin` / `user` kiểm tra quyền trên máy chủ; hỗ trợ xuất/nhập danh bạ CSV chuẩn UTF-8 BOM kèm tệp mẫu và kiểm tra dữ liệu sai/trùng.

---

## 2. Kết quả thảo luận của buổi học (Chủ đề: AJAX)
* Nắm vững nguyên lý hoạt động bất đồng bộ của AJAX (`fetch()` API, `FormData`, định dạng trao đổi `JSON`, thao tác cập nhật DOM cục bộ).
* Hiểu rõ cách bảo mật cho một endpoint AJAX trong PHP: kiểm tra Session đăng nhập, xác thực CSRF token, dùng Prepared Statement và trả về đúng mã trạng thái HTTP (`400`, `401`, `404`, `200`).
* Đối chiếu trực tiếp vào luồng chạy thực tế của cặp tệp `app.js` $\leftrightarrow$ `ajax_favorite.php` trong project của nhóm.

---

## 3. Đề xuất hoặc yêu cầu (nếu có)
* Nhóm đã triển khai xong tính năng AJAX yêu thích và hoàn thiện bộ hồ sơ bài tập lớn; nhóm xin ý kiến góp ý của thầy về phần xử lý phản hồi JSON và cơ chế fallback của nhóm đã hợp lý chưa ạ.
