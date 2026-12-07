-- ============================================================================
-- Dọn dẹp bảng / cột không còn được sử dụng trong code
-- Database: warehouse_db (MariaDB 10.4+ - XAMPP)
-- Kiểm tra ngày: 2026-12-07
--
-- Trước khi chạy trên staging, nên sao lưu:
--   mysqldump -u root -p warehouse_db > backup_truoc_khi_don_dep.sql
--
-- Script có thể chạy lại nhiều lần (dùng IF EXISTS).
-- ============================================================================

-- ---------------------------------------------------------------------------
-- 1. Bảng không còn sử dụng: device_monitors
--    (tính năng "màn hình kèm theo máy" đã bị gỡ; màn hình giờ là bản ghi
--     devices riêng và ghép PC qua devices.paired_pc_id)
--    Lưu ý: bảng đang có dữ liệu cũ, sẽ bị mất khi xóa.
-- ---------------------------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS device_monitors;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------------
-- 2. Cột không còn được đọc/ghi ở bất kỳ đâu trong code
-- ---------------------------------------------------------------------------

-- Cấu hình máy: bỏ "Màn hình tích hợp" (tính năng đã gỡ khỏi form thiết bị)
ALTER TABLE device_specs
    DROP COLUMN IF EXISTS screen_size;

-- Thiết bị: không dùng created_at / updated_at (lịch sử nhập kho nằm ở
-- device_history.action_date)
ALTER TABLE devices
    DROP COLUMN IF EXISTS created_at,
    DROP COLUMN IF EXISTS updated_at;

-- Phòng ban: không dùng created_at
ALTER TABLE departments
    DROP COLUMN IF EXISTS created_at;

-- Nhân viên: không dùng created_at
ALTER TABLE employees
    DROP COLUMN IF EXISTS created_at;

-- Phiếu bảo trì: không dùng created_at (dùng start_date / end_date)
ALTER TABLE maintenances
    DROP COLUMN IF EXISTS created_at;

-- Phiếu cấp phát / chuyển giao / thu hồi: không dùng created_at (dùng ticket_date)
ALTER TABLE tickets
    DROP COLUMN IF EXISTS created_at;

-- ---------------------------------------------------------------------------
-- 3. TÙY CHỌN: permissions.name
--    App không đọc cột này (tên quyền lấy từ catalog hard-code trong
--    app/models/Role.php), nhưng file database_rbac_migration.sql có INSERT
--    vào cột name. Nếu staging vẫn có thể chạy lại migration RBAC thì
--    KHÔNG nên xóa; chỉ bỏ comment dòng dưới khi chắc chắn không chạy lại.
-- ---------------------------------------------------------------------------
-- ALTER TABLE permissions
--     DROP COLUMN IF EXISTS name;

-- ---------------------------------------------------------------------------
-- 4. Kiểm tra sau khi chạy (kỳ vọng: 0 dòng)
-- ---------------------------------------------------------------------------
SELECT TABLE_NAME, COLUMN_NAME
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND (
        (TABLE_NAME = 'device_specs' AND COLUMN_NAME = 'screen_size')
     OR (TABLE_NAME = 'devices'      AND COLUMN_NAME IN ('created_at', 'updated_at'))
     OR (TABLE_NAME = 'departments'  AND COLUMN_NAME = 'created_at')
     OR (TABLE_NAME = 'employees'    AND COLUMN_NAME = 'created_at')
     OR (TABLE_NAME = 'maintenances' AND COLUMN_NAME = 'created_at')
     OR (TABLE_NAME = 'tickets'      AND COLUMN_NAME = 'created_at')
  );
