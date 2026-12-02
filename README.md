# FarmCare - Website quản lý trang trại gia súc, gia cầm

**Đề tài:** Nghiên cứu phương pháp cấu hình và tối ưu hóa MySQL cho các ứng dụng PHP tải nặng; xây dựng website quản lý trang trại chăn nuôi gia súc, gia cầm.

## 1. Công nghệ
- PHP 8.1+ (khuyến nghị PHP 8.2/8.3) và PDO MySQL.
- MySQL 8.0+ hoặc MariaDB phiên bản đi kèm XAMPP.
- HTML/CSS responsive, không cần framework ngoài.
- Mã hóa mật khẩu bằng `password_hash()`, kiểm tra bằng `password_verify()`, truy vấn PDO có tham số, CSRF token cho biểu mẫu POST, quyền admin/nhân viên.

## 2. Cài đặt bằng XAMPP
1. Giải nén thư mục `farm_manager` vào `C:\xampp\htdocs\farm_manager`.
2. Mở XAMPP Control Panel và khởi động **Apache** cùng **MySQL**.
3. Mở `http://localhost/phpmyadmin`.
4. Chọn tab **Import** và nhập file `database/farm_manager.sql`. File này tạo CSDL `farm_manager` và dữ liệu mẫu. **Lưu ý:** script khởi tạo sẽ xóa các bảng trùng tên trong CSDL `farm_manager`; hãy sao lưu nếu đang có dữ liệu.
5. Mở `config/database.php`, kiểm tra `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`. Thiết lập XAMPP thường dùng user `root`, mật khẩu trống, nhưng máy của bạn có thể đã cấu hình khác.
6. Truy cập `http://localhost/farm_manager/`. Nếu bạn giữ nguyên cấu trúc thư mục trong gói `FramCare/farmmanager` và đặt thư mục `FramCare` trong `htdocs/TQU`, địa chỉ tương ứng là `http://localhost/TQU/FramCare/farmmanager/`.

### Tài khoản mẫu
- Quản trị viên: `admin` / `admin123`
- Nhân viên: `nhanvien` / `nhanvien123`

Tài khoản và dữ liệu trên chỉ dành cho minh họa. Đổi mật khẩu, cấu hình HTTPS và sao lưu trước khi triển khai thật.

## 3. Chức năng
- Đăng nhập/đăng xuất, phân quyền quản trị viên và nhân viên.
- Tổng quan nhanh về số hồ sơ vật nuôi, kho, thú y, doanh thu và tồn kho thấp.
- Quản lý hồ sơ gia súc/gia cầm: thêm, sửa, xóa, tìm kiếm, lọc/phân trang.
- Quản lý thức ăn: mặt hàng, định mức, nhập/xuất kho, lịch sử giao dịch và khóa dòng `FOR UPDATE` trong transaction.
- Hồ sơ sức khỏe: chẩn đoán, điều trị, người phụ trách và lịch tái khám.
- Nhập sản lượng: sữa, trứng, thịt, con giống và nhóm khác.
- Ghi nhận bán hàng, khách hàng, số lượng, đơn giá và doanh thu.
- Báo cáo theo tháng.
- Quản lý tài khoản (chỉ admin), tự đổi mật khẩu và trang xem thông số / `EXPLAIN` dùng cho thực hành tối ưu MySQL.

## 4. Bố cục mã nguồn
- `config/database.php`: cấu hình PDO.
- `includes/app.php`: session, CSRF, helper, xác thực và phân quyền.
- `includes/header.php`, `includes/footer.php`: khung giao diện.
- `animals.php`, `feed.php`, `health.php`, `production.php`, `sales.php`: các module quản lý.
- `reports.php`, `optimization.php`, `users.php`: báo cáo, tối ưu, tài khoản.
- `database/farm_manager.sql`: schema, khóa ngoại, chỉ mục và dữ liệu mẫu.
- `database/performance.sql`: bài thực hành `EXPLAIN`, `ANALYZE TABLE` và kiểm tra kích thước bảng.
- `config/my.ini.sample`: ví dụ các tham số cấu hình, đã chú thích để tránh áp dụng sai máy chủ.

## 5. Những tối ưu được áp dụng trong thiết kế
1. **PDO và prepared statements:** giảm rủi ro SQL injection và tách giá trị khỏi SQL.
2. **Chỉ mục có mục tiêu:** khóa chính, unique key và index cho trường dùng tìm kiếm/lọc, ngày tháng, khóa ngoại. Cần kiểm tra `EXPLAIN` trên dữ liệu thực để đánh giá hiệu quả.
3. **Phân trang:** danh sách truy xuất tối đa 10 dòng mỗi trang thay vì đọc toàn bộ bảng.
4. **Chỉ lấy cột cần dùng:** tránh `SELECT *` ở các truy vấn danh sách lớn.
5. **Transaction và khóa dòng:** nhập/xuất kho kiểm tra tồn trong transaction; `SELECT ... FOR UPDATE` giúp giảm nguy cơ hai người xuất vượt tồn đồng thời.
6. **InnoDB và khóa ngoại:** hỗ trợ tính toàn vẹn dữ liệu, transaction và thao tác đồng thời.
7. **Cấu hình máy chủ có đo đạc:** theo dõi slow query log, `long_query_time`, `innodb_buffer_pool_size` và `max_connections`; điều chỉnh theo RAM, workload, số kết nối và kết quả kiểm thử, không dùng một cấu hình cho mọi máy.
8. **Dữ liệu và chỉ mục:** tránh lập chỉ mục mọi cột vì chúng chiếm dung lượng và làm tăng chi phí INSERT/UPDATE/DELETE.

## 6. Lưu ý về trang theo dõi tối ưu
- Trang `optimization.php` chỉ đọc biến cấu hình và chạy `EXPLAIN`; trang không tự thay đổi `my.ini` hoặc cấu hình máy chủ.
- Dung lượng bộ nhớ được hiển thị thêm theo MiB/GiB để dễ đọc. `Using where` trong `EXPLAIN` không mặc định là lỗi; cần đánh giá cùng `type`, `key`, `rows` và dữ liệu thực tế.
- Ảnh môi trường người dùng ghi nhận MariaDB 10.4.32, `innodb_buffer_pool_size` 16 MiB và `slow_query_log` OFF. Đây là thông số của máy tại thời điểm chụp, không phải cấu hình khuyến nghị chung.

## 7. Giới hạn hiện tại
- Đây là đồ án/demo chạy cục bộ; chưa có kiểm thử tải định lượng hoặc benchmark trước/sau.
- Báo cáo chỉ thể hiện số liệu thực có trong cơ sở dữ liệu, không phải số liệu vận hành của trang trại thật.
- Chức năng nghiệp vụ cốt lõi được cung cấp để học tập; triển khai thực tế cần thêm phân quyền theo từng bản ghi, audit log, sao lưu/khôi phục, CSRF/rate limiting nâng cao, HTTPS, chính sách mật khẩu và kiểm thử bảo mật.
- Không mở trực tiếp phpMyAdmin hay máy chủ MySQL ra Internet.

## 8. Kiểm tra nhanh sau cài đặt
- Đăng nhập bằng tài khoản mẫu.
- Thêm một hồ sơ vật nuôi mới, sửa thông tin, tìm theo mã, thử xóa hồ sơ mẫu không có liên kết.
- Nhập kho thức ăn, sau đó xuất một phần; xác nhận tồn kho được cập nhật và xuất vượt tồn bị từ chối.
- Thêm hồ sơ thú y, nhập sản lượng và ghi nhận bán hàng; đổi tháng ở trang báo cáo để xem dữ liệu.
- Mở trang **Theo dõi cấu hình & tối ưu MySQL** hoặc chạy `database/performance.sql` trong phpMyAdmin để xem `EXPLAIN`.

## 9. Tài liệu tham khảo
- MySQL 8.4 Reference Manual, “Optimization and Indexes”: https://dev.mysql.com/doc/refman/8.4/en/optimization-indexes.html
- MySQL 8.4 Reference Manual, “Optimizing SELECT Statements”: https://dev.mysql.com/doc/refman/8.4/en/select-optimization.html
- MySQL 8.4 Reference Manual, “Optimizing Queries with EXPLAIN”: https://dev.mysql.com/doc/refman/8.4/en/using-explain.html
- MySQL 8.4 Reference Manual, “InnoDB Buffer Pool”: https://dev.mysql.com/doc/refman/8.4/en/innodb-buffer-pool-resize.html
- PHP Manual, PDO: https://www.php.net/manual/en/book.pdo.php
- PHP Manual, Password Hashing: https://www.php.net/manual/en/ref.password.php
