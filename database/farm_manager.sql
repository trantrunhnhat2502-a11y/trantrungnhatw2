-- FarmCare: schema + dữ liệu mẫu cho MySQL 8.0+ / MariaDB tương thích XAMPP
CREATE DATABASE IF NOT EXISTS farm_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE farm_manager;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS sales;
DROP TABLE IF EXISTS production_records;
DROP TABLE IF EXISTS health_records;
DROP TABLE IF EXISTS feed_movements;
DROP TABLE IF EXISTS feed_items;
DROP TABLE IF EXISTS animals;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
 full_name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 last_login_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY (id), UNIQUE KEY uq_users_username (username), KEY idx_users_role_active (role,is_active)
) ENGINE=InnoDB;
CREATE TABLE animals (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
 animal_code VARCHAR(40) NOT NULL,
 name VARCHAR(120) NOT NULL,
 species ENUM('Bò','Trâu','Lợn','Dê','Gà','Vịt','Ngan','Ngỗng','Khác') NOT NULL,
 breed VARCHAR(100) NULL,
 sex ENUM('Đực','Cái','Chưa xác định') NOT NULL DEFAULT 'Chưa xác định',
 birth_date DATE NULL,
 quantity INT UNSIGNED NOT NULL DEFAULT 1,
 barn VARCHAR(100) NULL,
 status ENUM('Khỏe mạnh','Theo dõi','Đang điều trị','Đã bán','Đã chết') NOT NULL DEFAULT 'Khỏe mạnh',
 note TEXT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 PRIMARY KEY (id), UNIQUE KEY uq_animals_code (animal_code),
 KEY idx_animals_species_status (species,status), KEY idx_animals_created (created_at), KEY idx_animals_name (name), KEY idx_animals_barn (barn)
) ENGINE=InnoDB;
CREATE TABLE feed_items (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
 feed_code VARCHAR(40) NOT NULL,
 name VARCHAR(140) NOT NULL,
 feed_type VARCHAR(80) NOT NULL,
 unit VARCHAR(20) NOT NULL DEFAULT 'kg',
 stock_qty DECIMAL(12,2) NOT NULL DEFAULT 0,
 min_stock DECIMAL(12,2) NOT NULL DEFAULT 0,
 unit_price DECIMAL(14,2) NOT NULL DEFAULT 0,
 supplier VARCHAR(140) NULL,
 note TEXT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 PRIMARY KEY (id), UNIQUE KEY uq_feed_code (feed_code), KEY idx_feed_name (name), KEY idx_feed_stock (stock_qty,min_stock)
) ENGINE=InnoDB;
CREATE TABLE feed_movements (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
 feed_item_id BIGINT UNSIGNED NOT NULL,
 movement_type ENUM('IN','OUT') NOT NULL,
 quantity DECIMAL(12,2) NOT NULL,
 unit_price DECIMAL(14,2) NOT NULL DEFAULT 0,
 movement_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 reason VARCHAR(200) NULL,
 created_by BIGINT UNSIGNED NULL,
 PRIMARY KEY (id), KEY idx_feed_movement_item_date (feed_item_id,movement_date), KEY idx_feed_movement_date (movement_date),
 CONSTRAINT fk_movement_feed FOREIGN KEY (feed_item_id) REFERENCES feed_items(id) ON DELETE RESTRICT,
 CONSTRAINT fk_movement_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE health_records (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
 animal_id BIGINT UNSIGNED NULL,
 visit_date DATE NOT NULL,
 diagnosis VARCHAR(180) NOT NULL,
 treatment TEXT NULL,
 veterinarian VARCHAR(120) NULL,
 next_check DATE NULL,
 status ENUM('Đã xử lý','Đang theo dõi','Cần tái khám') NOT NULL DEFAULT 'Đang theo dõi',
 cost DECIMAL(14,2) NOT NULL DEFAULT 0,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY (id), KEY idx_health_visit_status (visit_date,status), KEY idx_health_animal_date (animal_id,visit_date),
 CONSTRAINT fk_health_animal FOREIGN KEY (animal_id) REFERENCES animals(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE production_records (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
 animal_id BIGINT UNSIGNED NULL,
 product_type ENUM('Sữa','Trứng','Thịt','Con giống','Khác') NOT NULL DEFAULT 'Khác',
 quantity DECIMAL(12,2) NOT NULL,
 unit VARCHAR(20) NOT NULL,
 record_date DATE NOT NULL,
 note VARCHAR(255) NULL,
 created_by BIGINT UNSIGNED NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY (id), KEY idx_production_date_type (record_date,product_type), KEY idx_production_animal_date (animal_id,record_date),
 CONSTRAINT fk_production_animal FOREIGN KEY (animal_id) REFERENCES animals(id) ON DELETE SET NULL,
 CONSTRAINT fk_production_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE sales (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
 item_name VARCHAR(160) NOT NULL,
 category ENUM('Vật nuôi','Sản phẩm','Khác') NOT NULL DEFAULT 'Sản phẩm',
 quantity DECIMAL(12,2) NOT NULL,
 unit VARCHAR(20) NOT NULL,
 unit_price DECIMAL(14,2) NOT NULL,
 customer VARCHAR(140) NULL,
 sold_at DATE NOT NULL,
 note VARCHAR(255) NULL,
 created_by BIGINT UNSIGNED NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY (id), KEY idx_sales_date (sold_at), KEY idx_sales_category_date (category,sold_at), KEY idx_sales_item (item_name),
 CONSTRAINT fk_sales_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Mật khẩu mẫu: admin123 và nhanvien123. Đổi mật khẩu sau khi đăng nhập.
INSERT INTO users(full_name,username,password_hash,role) VALUES
('Quản trị viên','admin','$2y$12$5trGI5ZtHg1ZoUdvPQoEIOgYtx5NKItOm4KobXKtZi6IohpnxQ6iu','admin'),
('Nhân viên trang trại','nhanvien','$2y$12$L37CaPgSaRda8hrrnIfnK.CSQ2cQG2Nka1l2EmPEI.RwSCn9/GIBW','staff');
INSERT INTO animals(animal_code,name,species,breed,sex,birth_date,quantity,barn,status,note) VALUES
('BO-001','Bò sữa số 01','Bò','Holstein Friesian','Cái','2023-02-15',1,'Chuồng A','Khỏe mạnh','Đàn bò sữa mẫu'),
('BO-002','Bò thịt số 02','Bò','Brahman','Đực','2022-06-09',1,'Chuồng A','Theo dõi','Kiểm tra cân nặng định kỳ'),
('GA-001','Đàn gà ta lứa 01','Gà','Gà ta','Chưa xác định','2026-02-10',120,'Khu gia cầm 1','Khỏe mạnh','Số lượng đại diện cho cả đàn'),
('VT-001','Đàn vịt siêu thịt','Vịt','CV Super M','Chưa xác định','2026-03-12',80,'Khu gia cầm 2','Khỏe mạnh',''),
('DE-001','Dê cái sinh sản 01','Dê','Bách Thảo','Cái','2024-01-20',1,'Chuồng B','Khỏe mạnh','');
INSERT INTO feed_items(feed_code,name,feed_type,unit,stock_qty,min_stock,unit_price,supplier) VALUES
('TA-001','Cám hỗn hợp gia cầm','Cám công nghiệp','kg',180,50,12500,'Cửa hàng nông nghiệp Minh Tâm'),
('TA-002','Cỏ voi tươi','Thức ăn xanh','kg',350,80,1800,'Nguồn tại trang trại'),
('TA-003','Ngô hạt','Ngũ cốc','kg',45,60,9200,'HTX địa phương'),
('TA-004','Thức ăn đậm đặc cho bò','Cám công nghiệp','kg',90,30,14500,'Cửa hàng nông nghiệp Minh Tâm');
INSERT INTO health_records(animal_id,visit_date,diagnosis,treatment,veterinarian,next_check,status,cost) VALUES
(2,'2026-10-20','Theo dõi thể trạng','Bổ sung dinh dưỡng, theo dõi ăn uống','Thú y Nguyễn Văn An','2026-10-30','Cần tái khám',250000),
(3,'2026-10-18','Kiểm tra định kỳ','Vệ sinh khu nuôi, bổ sung vitamin','Thú y Nguyễn Văn An','2026-11-18','Đã xử lý',180000);
INSERT INTO production_records(animal_id,product_type,quantity,unit,record_date,note,created_by) VALUES
(1,'Sữa',24.5,'lít','2026-10-25','Sản lượng ca sáng',1),
(3,'Trứng',76,'quả','2026-10-25','Thu hoạch buổi sáng',1),
(1,'Sữa',22.8,'lít','2026-10-26','Sản lượng ca sáng',1),
(3,'Trứng',82,'quả','2026-10-26','Thu hoạch buổi sáng',1);
INSERT INTO sales(item_name,category,quantity,unit,unit_price,customer,sold_at,note,created_by) VALUES
('Sữa tươi','Sản phẩm',30,'lít',18000,'Cửa hàng thực phẩm sạch','2026-10-24','Giao buổi sáng',1),
('Trứng gà ta','Sản phẩm',60,'quả',3500,'Khách lẻ','2026-10-25','',1);
INSERT INTO feed_movements(feed_item_id,movement_type,quantity,unit_price,movement_date,reason,created_by) VALUES
(1,'IN',180,12500,'2026-10-20 08:00:00','Nhập tồn đầu kỳ',1),(2,'IN',350,1800,'2026-10-20 08:00:00','Nhập tồn đầu kỳ',1),(3,'IN',45,9200,'2026-10-20 08:00:00','Nhập tồn đầu kỳ',1),(4,'IN',90,14500,'2026-10-20 08:00:00','Nhập tồn đầu kỳ',1);
