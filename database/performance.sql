-- Ví dụ thực hành tối ưu và theo dõi MySQL (chạy trong môi trường kiểm thử)
USE farm_manager;

-- 1. Xem cấu trúc và các chỉ mục hiện có
SHOW INDEX FROM animals;
SHOW INDEX FROM feed_items;

-- 2. Xem kế hoạch truy vấn trước/sau khi điều chỉnh chỉ mục
EXPLAIN SELECT id, animal_code, name, species, status
FROM animals
WHERE species = 'Bò' AND status = 'Khỏe mạnh'
ORDER BY id DESC LIMIT 10;

-- 3. Cập nhật thống kê bảng sau khi nạp lượng dữ liệu lớn
ANALYZE TABLE animals, feed_items, health_records, sales, production_records;

-- 4. Thống kê khối lượng bảng, để theo dõi xu hướng tăng trưởng
SELECT TABLE_NAME, TABLE_ROWS, DATA_LENGTH, INDEX_LENGTH
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'farm_manager'
ORDER BY DATA_LENGTH DESC;

-- 5. Slow query log là tùy chọn cấu hình cấp máy chủ; kiểm tra trạng thái hiện tại
SHOW VARIABLES LIKE 'slow_query_log';
SHOW VARIABLES LIKE 'long_query_time';

-- Không thêm chỉ mục hàng loạt theo cảm tính. Mọi thay đổi cần được đo bằng EXPLAIN
-- và benchmark trong điều kiện dữ liệu/tải tương đồng.
