# Buổi 3: Xây dựng Form an toàn

**Form Thêm thiết bị**  
Đề tài: Hệ thống quản lý phòng thực hành và thiết bị.

## 1. Cách chạy

- Mở thư mục dự án `C:\php-workspace`.
- Mở Terminal tại thư mục dự án.
- Chạy lệnh:

```bash
php -S localhost:8000
```

- Truy cập đường dẫn:

[http://localhost:8000/index.php](http://localhost:8000/index.php)

## 2. Các chức năng đã thực hiện

- Xây dựng form thêm thiết bị gồm 5 trường:
  - Mã thiết bị
  - Tên thiết bị
  - Phòng thực hành
  - Số lượng
  - Tình trạng
- Kiểm tra dữ liệu phía máy chủ bằng PHP.
- Kiểm tra trường bắt buộc, định dạng và độ dài dữ liệu.
- Kiểm tra phòng thực hành và tình trạng theo danh sách giá trị cho phép.
- Hiển thị thông báo lỗi ngay bên dưới từng trường.
- Giữ lại dữ liệu đã nhập khi xảy ra lỗi.
- Chuẩn hóa dữ liệu: loại bỏ khoảng trắng thừa và chuyển mã thiết bị thành chữ in hoa.
- Sử dụng `htmlspecialchars()` để mã hóa dữ liệu đầu ra, phòng chống XSS.
- Sử dụng CSRF Token để bảo vệ form khỏi yêu cầu giả mạo.
- Chưa lưu dữ liệu vào cơ sở dữ liệu.

## 3. Kịch bản kiểm thử

| STT | Dữ liệu nhập | Kết quả mong đợi |
|---|---|---|
| 1 | Nhập đầy đủ dữ liệu hợp lệ | Hiển thị thông báo thêm thiết bị thành công |
| 2 | Để trống tất cả các trường | Hiển thị thông báo lỗi tại các trường bắt buộc |
| 3 | Mã thiết bị có ký tự không hợp lệ | Hiển thị thông báo lỗi định dạng mã thiết bị |
| 4 | Tên thiết bị quá ngắn hoặc quá dài | Hiển thị thông báo lỗi độ dài |
| 5 | Số lượng là chữ, số thập phân hoặc ngoài khoảng 1–1000 | Hiển thị thông báo lỗi số lượng |
| 6 | Gửi giá trị phòng hoặc tình trạng không nằm trong danh sách cho phép | Hiển thị thông báo lỗi tương ứng |
| 7 | Nhập `<script>alert(1)</script>` vào tên thiết bị | Nội dung được hiển thị dưới dạng văn bản, không thực thi JavaScript |
| 8 | Gửi POST không có CSRF Token hoặc Token không hợp lệ | Trả về lỗi HTTP 403 |

## 4. Công nghệ sử dụng

- PHP
- HTML
- CSS
- Visual Studio Code

## 5. Hạn chế hiện tại

Form hiện tại mới thực hiện việc nhập dữ liệu, kiểm tra hợp lệ và hiển thị thông báo. Dữ liệu chưa được lưu vào cơ sở dữ liệu.
