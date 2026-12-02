<?php
require_once __DIR__ . '/includes/app.php';
require_login();

$page_title = 'Theo dõi tối ưu MySQL';
$pdo = db();
$vars = [];
$explain = [];
$readError = '';

try {
    $vars = $pdo->query("SHOW VARIABLES WHERE Variable_name IN (
        'version','innodb_buffer_pool_size','max_connections','slow_query_log',
        'long_query_time','tmp_table_size','max_heap_table_size'
    )")->fetchAll();
} catch (Throwable $e) {
    $readError = 'Không đọc được thông số cấu hình MySQL: ' . $e->getMessage();
}

try {
    $explain = $pdo->query("EXPLAIN SELECT id, animal_code, name, species, status
        FROM animals
        WHERE species = 'Bò' AND status = 'Khỏe mạnh'
        ORDER BY id DESC
        LIMIT 10")->fetchAll();
} catch (Throwable $e) {
    $readError = $readError ?: 'Không chạy được EXPLAIN: ' . $e->getMessage();
}

$settings = [];
foreach ($vars as $v) {
    $settings[$v['Variable_name']] = $v['Value'];
}
$formatBytes = static function ($value): string {
    $bytes = (float)$value;
    if ($bytes >= 1024 * 1024 * 1024) return number_format($bytes / (1024 * 1024 * 1024), 2) . ' GiB';
    if ($bytes >= 1024 * 1024) return number_format($bytes / (1024 * 1024), 0) . ' MiB';
    if ($bytes >= 1024) return number_format($bytes / 1024, 0) . ' KiB';
    return number_format($bytes, 0) . ' byte';
};
$byteVariables = ['innodb_buffer_pool_size', 'tmp_table_size', 'max_heap_table_size'];

require __DIR__ . '/includes/header.php';
?>
<div class="page-actions">
    <div>
        <h2>Theo dõi cấu hình & tối ưu MySQL</h2>
        <p>Các thông số hiện tại và ví dụ kiểm tra kế hoạch thực thi truy vấn.</p>
    </div>
</div>
<div class="note" style="margin-bottom:18px">
    Đây là trang đọc thông tin cấu hình để phục vụ học tập. Không tự động thay đổi cấu hình MySQL trên máy chủ.
    Hãy sao lưu và thử trên môi trường kiểm thử trước khi điều chỉnh tải thực tế.
</div>
<?php if ($readError !== ''): ?>
    <div class="alert alert-warning"><?= e($readError) ?></div>
<?php endif; ?>
<div class="dashboard-grid">
    <div class="panel">
        <div class="panel-head"><div><h3>Thông số MySQL hiện tại</h3><div class="panel-sub">Lấy trực tiếp từ SHOW VARIABLES</div></div></div>
        <div class="table-wrap" style="box-shadow:none">
            <table class="data-table">
                <thead><tr><th>Tham số</th><th>Giá trị hiện tại</th><th>Diễn giải</th></tr></thead>
                <tbody>
                <?php foreach ($vars as $v):
                    $name = $v['Variable_name'];
                    $value = $v['Value'];
                    $display = in_array($name, $byteVariables, true) ? $formatBytes($value) . ' (' . $value . ' byte)' : $value;
                    $meaning = [
                        'version' => 'Phiên bản máy chủ cơ sở dữ liệu.',
                        'innodb_buffer_pool_size' => 'Bộ nhớ đệm dữ liệu và chỉ mục InnoDB.',
                        'max_connections' => 'Số kết nối đồng thời tối đa.',
                        'slow_query_log' => 'Bật/tắt ghi nhật ký truy vấn chậm.',
                        'long_query_time' => 'Ngưỡng thời gian (giây) để xem xét truy vấn chậm.',
                        'tmp_table_size' => 'Giới hạn kích thước bảng tạm trong bộ nhớ.',
                        'max_heap_table_size' => 'Giới hạn kích thước bảng MEMORY.'
                    ][$name] ?? '';
                ?>
                    <tr><td><b><?= e($name) ?></b></td><td><?= e($display) ?></td><td><?= e($meaning) ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$vars): ?><tr><td colspan="3">Không đọc được biến hoặc tài khoản CSDL không có quyền phù hợp.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (isset($settings['innodb_buffer_pool_size']) && (float)$settings['innodb_buffer_pool_size'] <= 16 * 1024 * 1024): ?>
            <div class="note" style="margin-top:14px">Lưu ý: InnoDB buffer pool hiện ở mức <?= e($formatBytes($settings['innodb_buffer_pool_size'])) ?>. Mức này có thể đủ cho dữ liệu demo nhỏ, nhưng cần đo lại khi dữ liệu tăng. Không tăng tùy tiện trên máy đang chạy đồng thời Windows, Apache và các ứng dụng khác.</div>
        <?php endif; ?>
        <?php if (strtoupper((string)($settings['slow_query_log'] ?? '')) === 'OFF'): ?>
            <div class="note" style="margin-top:10px">Slow query log hiện đang tắt. Nếu cần điều tra truy vấn chậm, hãy bật có thời hạn trong môi trường kiểm thử và quản lý dung lượng tệp log.</div>
        <?php endif; ?>
    </div>
    <div class="panel">
        <div class="panel-head"><div><h3>Quy trình tối ưu khuyến nghị</h3><div class="panel-sub">Đo lường trước khi thay đổi</div></div></div>
        <?php foreach ([
            ['1. Theo dõi', 'Bật slow query log trong môi trường kiểm thử; tìm truy vấn chậm lặp lại.'],
            ['2. Phân tích', 'Dùng EXPLAIN để xem chỉ mục được sử dụng và số dòng cần quét.'],
            ['3. Điều chỉnh', 'Thêm chỉ mục đúng truy vấn, phân trang, chọn cột cần thiết; tránh SELECT *.'],
            ['4. Đo lại', 'So sánh thời gian và tài nguyên trước/sau bằng cùng bộ dữ liệu.']
        ] as $item): ?>
            <div class="low-stock-item"><div><b><?= e($item[0]) ?></b><small><?= e($item[1]) ?></small></div></div>
        <?php endforeach; ?>
    </div>
</div>
<div class="panel" style="margin-top:18px">
    <div class="panel-head"><div><h3>Kết quả EXPLAIN mẫu: lọc đàn bò khỏe mạnh</h3><div class="panel-sub">Kế hoạch thực thi phụ thuộc dữ liệu, thống kê và phiên bản MySQL/MariaDB.</div></div></div>
    <div class="table-wrap" style="box-shadow:none">
        <table class="data-table">
            <thead><tr><?php if ($explain): foreach (array_keys($explain[0]) as $k): ?><th><?= e($k) ?></th><?php endforeach; endif; ?></tr></thead>
            <tbody>
            <?php foreach ($explain as $row): ?><tr><?php foreach ($row as $v): ?><td><?= e($v === null ? 'NULL' : $v) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
            <?php if (!$explain): ?><tr><td>Chưa có kết quả EXPLAIN.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="code-block" style="margin-top:14px">EXPLAIN SELECT id, animal_code, name, species, status
FROM animals
WHERE species = 'Bò' AND status = 'Khỏe mạnh'
ORDER BY id DESC
LIMIT 10;</div>
    <p class="muted" style="font-size:11px">Hãy xem cột <b>key</b>, <b>type</b>, <b>rows</b> và <b>Extra</b>. `Using where` không tự nó là lỗi; cần đọc cùng loại truy cập, chỉ mục và số dòng ước lượng. Chỉ mục có ích phải được xác minh bằng truy vấn thật.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
