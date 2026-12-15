# LAB 04: KẾT NỐI VÀ TRUY VẤN CƠ SỞ DỮ LIỆU TRONG PHP

### 1. Phân biệt MySQL và phpMyAdmin
* **MySQL:** Hệ quản trị cơ sở dữ liệu quan hệ (RDBMS) lưu trữ và quản lý dữ liệu thông qua ngôn ngữ truy vấn SQL.
* **phpMyAdmin:** Ứng dụng web miễn phí viết bằng PHP cung cấp giao diện đồ họa giúp quản trị MySQL dễ dàng trên trình duyệt.

### 2. Phân biệt Database, Table, Record và Field
* **Database (Cơ sở dữ liệu):** Nơi chứa tập hợp các bảng dữ liệu có liên quan đến nhau.
* **Table (Bảng):** Cấu trúc lưu trữ dữ liệu dạng lưới gồm các hàng và cột trong Database.
* **Record (Bản ghi):** Một dòng dữ liệu ngang trong bảng, chứa thông tin đầy đủ của một đối tượng.
* **Field (Trường):** Một cột dọc trong bảng, thể hiện một thuộc tính cụ thể của đối tượng.

### 3. Giải thích PRIMARY KEY, AUTO_INCREMENT và UNIQUE
* **PRIMARY KEY:** Khóa chính, định danh duy nhất mỗi bản ghi trong bảng và không được phép `NULL`.
* **AUTO_INCREMENT:** Tự động tăng giá trị số nguyên thêm 1 mỗi khi chèn một bản ghi mới.
* **UNIQUE:** Đảm bảo dữ liệu trong cột là duy nhất, không được trùng lặp giữa các hàng.

### 4. Phân biệt MySQLi Procedural và MySQLi Object-Oriented
* **MySQLi Procedural:** Lập trình hướng thủ tục, gọi từng hàm độc lập và luôn phải truyền biến kết nối `$conn` vào tham số đầu tiên.
* **MySQLi Object-Oriented:** Lập trình hướng đối tượng, thao tác thông qua các đối tượng và phương thức (`$conn->query()`, `$stmt->execute()`), cấu trúc rõ ràng và dễ bảo trì hơn.

### 5. Phân biệt `fetch_assoc()` và `fetch_all()`
* **`fetch_assoc()`:** Lấy từng dòng kết quả một dưới dạng mảng kết hợp (tên cột làm key).
* **`fetch_all()`:** Lấy toàn bộ các dòng kết quả trả về cùng lúc dưới dạng mảng đa chiều.

### 6. Mục đích của Export và Import cơ sở dữ liệu
* **Export:** Xuất cấu trúc và dữ liệu ra file `.sql` nhằm mục đích sao lưu (backup) hoặc chuyển dữ liệu sang máy khác.
* **Import:** Nhập dữ liệu từ file `.sql` vào MySQL để khôi phục (restore) cơ sở dữ liệu.
---
# BÁO CÁO THỰC HÀNH LAB 05 - PDO

### 1. So sánh PDO kết nối và truy vấn giữa MySQL và SQLite
* **Giống nhau:** Đều dùng chung các phương thức PDO (`new PDO()`, `prepare()`, `execute()`, `query()`, `fetch()`, `fetchAll(PDO::FETCH_ASSOC)`), bắt lỗi bằng `PDOException` và đóng kết nối bằng `$conn = null`.
* **Khác nhau:**
  * **Chuỗi DSN:** MySQL cần `mysql:host=...;port=...;dbname=...` kèm tài khoản `username`, `password`; trong khi SQLite chỉ cần đường dẫn tới file `sqlite:đường_dẫn_file.sqlite`, không cần chạy server riêng hay mật khẩu.
  * **Cú pháp SQL:** MySQL dùng `INT AUTO_INCREMENT`, còn SQLite dùng `INTEGER PRIMARY KEY AUTOINCREMENT`.

### 2. So sánh chuỗi kết nối DSN giữa MySQL, SQLite và SQL Server
* **MySQL:** `mysql:host=localhost;port=3306;dbname=ten_db;charset=utf8mb4`
* **SQLite:** `sqlite:/duong_dan/ten_file.sqlite`
* **SQL Server:** `sqlsrv:Server=localhost;Database=ten_db`
