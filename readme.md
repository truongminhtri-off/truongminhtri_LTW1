# Báo cáo thực hành Lab 03 - PHP & MySQL

## 1. Phân biệt các lệnh nhúng file trong PHP (Câu B)
- `include`: Nhúng file, nếu file không tồn tại sẽ báo lỗi `Warning` nhưng chương trình vẫn tiếp tục chạy.
- `require`: Nhúng file bắt buộc, nếu file không tồn tại sẽ báo lỗi nghiêm trọng (`Fatal Error`) và dừng toàn bộ chương trình.
- `include_once`: Giống `include`, nhưng PHP sẽ kiểm tra nếu file đã được nhúng trước đó thì sẽ không nhúng lại lần nữa.
- `require_once`: Giống `require`, nhưng đảm bảo file chỉ được nhúng tối đa một lần, tránh lỗi khai báo trùng hàm hoặc trùng class.

## 2. Tìm hiểu về Function trong PHP (Câu C)
- **Mục đích và lợi ích**: Chia nhỏ chương trình thành các khối xử lý độc lập, giúp tái sử dụng mã nguồn, dễ bảo trì và tránh lặp code.
- **Các loại Function đã sử dụng**: Hàm có sẵn của PHP (`number_format`, `count`, `trim`, `htmlspecialchars`...) và hàm do người dùng tự định nghĩa (`formatPrice`, `getTotalQuantity`, `getTotalPrice`, `showProductTable`).
- **Phân biệt Parameter và Argument**:
  - *Parameter (Tham số)*: Biến được khai báo trong phần định nghĩa hàm (ví dụ: `$price, $currency`).
  - *Argument (Đối số)*: Giá trị thực tế được truyền vào khi gọi hàm (ví dụ: `16500000, "VNĐ"`).
- **Hàm sử dụng tham số mặc định**: `formatPrice($price, $currency = "đ", $decimals = 0)` và `showProductTable(...)`.
- **Phân biệt `return` và `echo`**: `return` trả kết quả về cho nơi gọi hàm để tiếp tục tính toán/xử lý và kết thúc hàm; `echo` chỉ in trực tiếp dữ liệu ra màn hình trình duyệt.
- **Lợi ích tổ chức hàm trong file riêng**: Quản lý tập trung, gọn gàng, chỉ cần nhúng file `common.php` ở bất kỳ trang nào cần dùng.

## 3. Lập trình hướng đối tượng OOP (Câu D)
- **Khi nào dùng Function vs Class & Object**: Dùng *Function* cho các tác vụ xử lý độc lập, đơn giản; dùng *Class & Object* khi cần mô hình hóa các thực thể có thuộc tính và hành vi gắn liền nhau (như Sinh viên, Sản phẩm).
- **Từ khóa `$this`**: Đại diện cho chính đối tượng hiện tại đang gọi phương thức hoặc truy cập thuộc tính bên trong lớp.
- **Toán tử mũi tên (`->`)**: Dùng để truy cập thuộc tính hoặc gọi phương thức của một đối tượng cụ thể.
- **Lợi ích của tái sử dụng phương thức**: Tránh viết lại logic tính toán (như `getAverage()` được gọi lại bên trong `getRank()` và `getScholarship()`), đảm bảo tính nhất quán khi cập nhật công thức.

## 4. Phương thức GET và POST (Câu F)
- **Cách thức truyền dữ liệu & vị trí**:
  - *GET*: Dữ liệu được đính kèm trực tiếp trên thanh địa chỉ **URL (Query String)** sau dấu `?` (ví dụ: `?fullname=An&age=20`).
  - *POST*: Dữ liệu được đóng gói ngầm bên trong **Request Body** của gói tin HTTP, không hiển thị trên URL.
- **Trường hợp sử dụng**:
  - *GET*: Dùng cho tìm kiếm, lọc dữ liệu, phân trang hoặc chia sẻ liên kết.
  - *POST*: Dùng khi gửi dữ liệu nhạy cảm (mật khẩu), dữ liệu lớn, tải tệp tin lên hoặc thêm/sửa/xóa dữ liệu trong cơ sở dữ liệu.
