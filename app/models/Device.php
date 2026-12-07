<?php
/**
 * File: app/models/Device.php
 * Model quản lý thiết bị trong kho
 */

require_once __DIR__ . '/../../core/Model.php';
require_once __DIR__ . '/DeviceSpec.php';
require_once __DIR__ . '/DeviceHistory.php';

class Device extends Model {
    protected string $table = 'devices';

    public static function isPcType(string $type): bool {
        return strcasecmp(trim($type), 'PC') === 0;
    }

    public static function isMonitorType(string $type): bool {
        foreach (['MH', 'Màn hình', 'Màn hình rời', 'Monitor'] as $monitorType) {
            if (strcasecmp(trim($type), $monitorType) === 0) {
                return true;
            }
        }
        return false;
    }

    /**
     * Xây dựng mệnh đề WHERE và danh sách tham số từ mảng bộ lọc
     */
    private function buildFilterConditions(array $filters): array {
        $where = [];
        $params = [];

        // Ô từ khóa chỉ tìm theo STT/ID.
        if (!empty($filters['keyword'])) {
            $keyword = trim((string)$filters['keyword']);
            if (preg_match('/^#?(\d+)$/', $keyword, $matches) === 1) {
                $where[] = "CAST(d.id AS CHAR) LIKE :kw_id";
                $params['kw_id'] = $matches[1] . '%';
            } else {
                $where[] = "1 = 0";
            }
        }

        // Lọc theo loại chuẩn: PC, Laptop, Màn hình và Khác (gồm máy in, thiết bị ngoại vi...)
        if (!empty($filters['type'])) {
            $typeFilter = mb_strtolower(trim((string)$filters['type']));
            if ($typeFilter === 'pc') {
                $where[] = "LOWER(TRIM(d.type)) = 'pc'";
            } elseif ($typeFilter === 'laptop') {
                $where[] = "LOWER(TRIM(d.type)) = 'laptop'";
            } elseif (in_array($typeFilter, ['màn hình', 'màn hình rời', 'mh', 'monitor'], true)) {
                $where[] = "LOWER(TRIM(d.type)) IN ('mh', 'màn hình', 'màn hình rời', 'monitor')";
            } elseif (in_array($typeFilter, ['khác', 'khac'], true)) {
                $where[] = "LOWER(TRIM(d.type)) NOT IN ('pc', 'laptop', 'mh', 'màn hình', 'màn hình rời', 'monitor')";
            } else {
                $where[] = "LOWER(TRIM(d.type)) = :type";
                $params['type'] = $typeFilter;
            }
        }

        // Lọc theo Hãng
        if (!empty($filters['brand'])) {
            $where[] = "d.brand = :brand";
            $params['brand'] = $filters['brand'];
        }

        // Lọc theo Trạng thái (in_stock, allocated, maintenance, liquidated)
        if (!empty($filters['status'])) {
            $where[] = "d.status = :status";
            $params['status'] = $filters['status'];
        }

        // Lọc theo Tình trạng (new, used, broken, under_warranty)
        if (!empty($filters['condition_state'])) {
            $where[] = "d.condition_state = :condition_state";
            $params['condition_state'] = $filters['condition_state'];
        }

        // Lọc theo Phòng ban đang sử dụng
        if (!empty($filters['department_id'])) {
            $where[] = "d.current_department_id = :department_id";
            $params['department_id'] = (int)$filters['department_id'];
        }

        if (!empty($filters['employee_id'])) {
            $where[] = "d.current_employee_id = :employee_id";
            $params['employee_id'] = (int)$filters['employee_id'];
        }

        // Lọc theo cấu hình CPU
        if (!empty($filters['cpu'])) {
            $where[] = "s.cpu LIKE :cpu";
            $params['cpu'] = '%' . trim($filters['cpu']) . '%';
        }

        // Lọc theo dung lượng RAM
        if (!empty($filters['ram_gb'])) {
            $where[] = "s.ram_gb = :ram_gb";
            $params['ram_gb'] = (int)$filters['ram_gb'];
        }

        // Lọc theo SSD
        if (!empty($filters['ssd_capacity'])) {
            $where[] = "s.ssd_capacity LIKE :ssd_capacity";
            $params['ssd_capacity'] = '%' . trim($filters['ssd_capacity']) . '%';
        }

        // Lọc thiết bị cấp tạm quá hạn
        if (!empty($filters['is_overdue']) && $filters['is_overdue'] == 1) {
            $where[] = "d.is_temporary = 1 AND d.status = 'allocated' AND d.expected_return_date < CURDATE()";
        }

        // Lọc thiết bị sắp hết hạn bảo hành (trong vòng 30 ngày)
        if (!empty($filters['expiring_warranty']) && $filters['expiring_warranty'] == 1) {
            $where[] = "d.warranty_expiry IS NOT NULL AND d.warranty_expiry >= CURDATE() AND d.warranty_expiry <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
        }

        $whereClause = !empty($where) ? "WHERE " . implode(' AND ', $where) : "";
        return [$whereClause, $params];
    }

    /**
     * Lấy danh sách thiết bị có phân trang và bộ lọc nâng cao
     */
    public function getList(array $filters = [], int $page = 1, int $perPage = 10): array {
        [$whereClause, $params] = $this->buildFilterConditions($filters);
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT d.*, 
                       s.cpu, s.mainboard, s.ram_gb, s.ram_type, s.ssd_capacity, s.hdd_capacity, s.gpu,
                       e.fullname AS employee_name, e.code AS employee_code,
                       dep.name AS department_name, dep.code AS department_code
                FROM {$this->table} d
                LEFT JOIN device_specs s ON d.id = s.device_id
                LEFT JOIN employees e ON d.current_employee_id = e.id
                LEFT JOIN departments dep ON d.current_department_id = dep.id
                {$whereClause}
                ORDER BY d.id DESC
                LIMIT {$perPage} OFFSET {$offset}";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Đếm tổng số bản ghi phù hợp bộ lọc (để tính số trang)
     */
    public function countFiltered(array $filters = []): int {
        [$whereClause, $params] = $this->buildFilterConditions($filters);

        $sql = "SELECT COUNT(*) 
                FROM {$this->table} d
                LEFT JOIN device_specs s ON d.id = s.device_id
                {$whereClause}";

        return $this->count($sql, $params);
    }

    /**
     * Lấy toàn bộ danh sách phù hợp bộ lọc để xuất Excel / CSV
     */
    public function getAllForExport(array $filters = []): array {
        [$whereClause, $params] = $this->buildFilterConditions($filters);

        $sql = "SELECT d.*, 
                       s.cpu, s.mainboard, s.ram_gb, s.ram_type, s.ssd_capacity, s.hdd_capacity, s.gpu,
                       e.fullname AS employee_name, e.code AS employee_code,
                       dep.name AS department_name
                FROM {$this->table} d
                LEFT JOIN device_specs s ON d.id = s.device_id
                LEFT JOIN employees e ON d.current_employee_id = e.id
                LEFT JOIN departments dep ON d.current_department_id = dep.id
                {$whereClause}
                ORDER BY d.id DESC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Danh sách dung lượng RAM đang có trong kho (để dựng bộ lọc)
     */
    public function getRamOptions(): array {
        $rows = $this->fetchAll(
            "SELECT DISTINCT ram_gb FROM device_specs
             WHERE ram_gb IS NOT NULL AND ram_gb > 0
             ORDER BY ram_gb"
        );
        return array_map(static fn(array $row): int => (int)$row['ram_gb'], $rows);
    }

    /**
     * STT (ID) dự kiến của thiết bị sắp được thêm
     */
    public function nextId(): int {
        $row = $this->fetch(
            "SELECT AUTO_INCREMENT FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table",
            ['table' => $this->table]
        );
        $next = (int)($row['AUTO_INCREMENT'] ?? 0);
        if ($next > 0) {
            return $next;
        }
        $fallback = $this->fetch("SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM {$this->table}");
        return max(1, (int)($fallback['next_id'] ?? 1));
    }

    /**
     * Tìm thiết bị theo ID kèm chi tiết cấu hình và người đang giữ
     */
    public function findByIdWithSpec(int $id): ?array {
        $sql = "SELECT d.*, 
                       s.cpu, s.mainboard, s.ram_gb, s.ram_type, s.ssd_capacity, s.hdd_capacity, s.gpu,
                       s.notes AS spec_notes,
                       e.fullname AS employee_name, e.code AS employee_code, e.phone AS employee_phone, e.email AS employee_email,
                       dep.name AS department_name, dep.code AS department_code,
                       pc.device_code AS paired_pc_code, pc.type AS paired_pc_type
                FROM {$this->table} d
                LEFT JOIN device_specs s ON d.id = s.device_id
                LEFT JOIN employees e ON d.current_employee_id = e.id
                LEFT JOIN departments dep ON d.current_department_id = dep.id
                LEFT JOIN {$this->table} pc ON d.paired_pc_id = pc.id
                WHERE d.id = :id LIMIT 1";

        $device = $this->fetch($sql, ['id' => $id]);
        if ($device) {
            $device['paired_monitors'] = $this->fetchAll(
                "SELECT id, device_code, type, brand, model, serial_number, status
                 FROM {$this->table}
                 WHERE paired_pc_id = :pc_id
                 ORDER BY id",
                ['pc_id' => $id]
            );
        }
        return $device;
    }

    public function findForUpdate(int $id): ?array {
        return $this->fetch(
            "SELECT id, type, status, current_employee_id, paired_pc_id
             FROM {$this->table}
             WHERE id = :id
             FOR UPDATE",
            ['id' => $id]
        );
    }

    public function getPairedMonitors(int $pcId): array {
        return $this->fetchAll(
            "SELECT id, type, status, current_employee_id, paired_pc_id
             FROM {$this->table}
             WHERE paired_pc_id = :pc_id
             ORDER BY id",
            ['pc_id' => $pcId]
        );
    }

    public function setPairedPc(int $monitorId, ?int $pcId): void {
        $this->query(
            "UPDATE {$this->table} SET paired_pc_id = :pc_id WHERE id = :monitor_id",
            ['pc_id' => $pcId, 'monitor_id' => $monitorId]
        );
    }

    /**
     * Thêm mới thiết bị và cấu hình trong một Transaction
     */
    public function create(array $deviceData, array $specData, int $userId): int {
        $this->beginTransaction();
        try {
            do {
                $deviceCode = 'TB' . strtoupper(bin2hex(random_bytes(12)));
            } while ($this->isCodeExists($deviceCode));

            $sql = "INSERT INTO {$this->table} 
                    (device_code, type, brand, model, serial_number, import_date, warranty_expiry, condition_state, status, notes)
                    VALUES 
                    (:device_code, :type, :brand, :model, :serial_number, :import_date, :warranty_expiry, :condition_state, :status, :notes)";

            $this->query($sql, [
                'device_code'     => $deviceCode,
                'type'            => $deviceData['type'],
                'brand'           => trim($deviceData['brand']),
                'model'           => trim($deviceData['model']),
                'serial_number'   => !empty($deviceData['serial_number']) ? trim($deviceData['serial_number']) : null,
                'import_date'     => $deviceData['import_date'],
                'warranty_expiry' => !empty($deviceData['warranty_expiry']) ? $deviceData['warranty_expiry'] : null,
                'condition_state' => $deviceData['condition_state'] ?? 'new',
                'status'          => $deviceData['status'] ?? 'in_stock',
                'notes'           => !empty($deviceData['notes']) ? trim($deviceData['notes']) : null
            ]);

            $deviceId = $this->lastInsertId();

            // Lưu cấu hình chi tiết
            $specModel = new DeviceSpec();
            $specModel->create($deviceId, $specData);

            // Ghi nhật ký lịch sử nhập kho
            $historyModel = new DeviceHistory();
            $historyModel->log([
                'device_id'    => $deviceId,
                'ticket_id'    => null,
                'action_type'  => 'import',
                'performed_by' => $userId,
                'description'  => "Nhập kho thiết bị mới STT {$deviceId}: {$deviceData['type']} {$deviceData['brand']} {$deviceData['model']}"
            ]);

            $this->commit();
            return $deviceId;
        } catch (Exception $e) {
            $this->rollBack();
            throw $e;
        }
    }

    /**
     * Cập nhật thông tin thiết bị và cấu hình
     */
    public function update(int $id, array $deviceData, array $specData): bool {
        $this->beginTransaction();
        try {
            $sql = "UPDATE {$this->table} SET 
                        type = :type,
                        brand = :brand,
                        model = :model,
                        serial_number = :serial_number,
                        import_date = :import_date,
                        warranty_expiry = :warranty_expiry,
                        condition_state = :condition_state,
                        status = :status,
                        notes = :notes
                    WHERE id = :id";

            $this->query($sql, [
                'id'              => $id,
                'type'            => $deviceData['type'],
                'brand'           => trim($deviceData['brand']),
                'model'           => trim($deviceData['model']),
                'serial_number'   => !empty($deviceData['serial_number']) ? trim($deviceData['serial_number']) : null,
                'import_date'     => $deviceData['import_date'],
                'warranty_expiry' => !empty($deviceData['warranty_expiry']) ? $deviceData['warranty_expiry'] : null,
                'condition_state' => $deviceData['condition_state'],
                'status'          => $deviceData['status'],
                'notes'           => !empty($deviceData['notes']) ? trim($deviceData['notes']) : null
            ]);

            // Cập nhật cấu hình
            $specModel = new DeviceSpec();
            $specModel->update($id, $specData);

            $this->commit();
            return true;
        } catch (Exception $e) {
            $this->rollBack();
            throw $e;
        }

    }

    /**
     * Xóa thiết bị, và tùy chọn nhân viên cùng các thiết bị khác đang được giao.
     */
    public function delete(int $id, bool $deleteEmployee = false, bool $confirmOtherDevices = false): array {
        $this->beginTransaction();

        try {
            $device = $this->fetch(
                "SELECT id, current_employee_id FROM {$this->table} WHERE id = :id FOR UPDATE",
                ['id' => $id]
            );
            if (!$device) {
                $this->rollBack();
                return ['status' => 'not_found'];
            }

            $employee = null;
            $otherDevices = [];
            if ($deleteEmployee && !empty($device['current_employee_id'])) {
                $employeeId = (int)$device['current_employee_id'];
                $employee = $this->fetch(
                    "SELECT id, fullname, code FROM employees WHERE id = :id FOR UPDATE",
                    ['id' => $employeeId]
                );
                $otherDevices = $this->fetchAll(
                    "SELECT id, device_code, type, brand, model
                     FROM {$this->table}
                     WHERE current_employee_id = :employee_id AND id <> :device_id
                     ORDER BY id
                     FOR UPDATE",
                    ['employee_id' => $employeeId, 'device_id' => $id]
                );

                if ($employee && !empty($otherDevices) && !$confirmOtherDevices) {
                    $this->rollBack();
                    return [
                        'status' => 'confirmation_required',
                        'employee' => $employee,
                        'other_devices' => $otherDevices
                    ];
                }

                if ($employee && !empty($otherDevices)) {
                    $this->query(
                        "UPDATE {$this->table}
                         SET current_employee_id = NULL,
                             current_department_id = NULL,
                             status = 'in_stock',
                             paired_pc_id = NULL,
                             is_temporary = 0,
                             expected_return_date = NULL
                         WHERE current_employee_id = :employee_id AND id <> :device_id",
                        ['employee_id' => $employeeId, 'device_id' => $id]
                    );
                }
            }

            $this->query("DELETE FROM ticket_details WHERE device_id = :id", ['id' => $id]);
            $deleted = $this->query("DELETE FROM {$this->table} WHERE id = :id", ['id' => $id]);
            if ($employee) {
                $this->query("DELETE FROM employees WHERE id = :id", ['id' => $employee['id']]);
            }
            $this->commit();

            return [
                'status' => $deleted->rowCount() > 0 ? 'deleted' : 'not_found',
                'employee_deleted' => (bool)$employee,
                'returned_devices' => count($otherDevices)
            ];
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->rollBack();
            }

            throw $exception;
        }
    }

    /**
     * Kiểm tra mã thiết bị đã tồn tại chưa
     */
    public function isCodeExists(string $code, int $excludeId = 0): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE device_code = :code AND id != :excludeId";
        return (bool)$this->count($sql, ['code' => $code, 'excludeId' => $excludeId]);
    }

    /**
     * Lấy danh sách thiết bị đang "Trong kho" (in_stock) để cấp phát
     */
    public function getAvailableInStock(): array {
        $sql = "SELECT d.id, d.device_code, d.type, d.brand, d.model, s.cpu, s.ram_gb, s.ssd_capacity
                FROM {$this->table} d
                LEFT JOIN device_specs s ON d.id = s.device_id
                WHERE d.status = 'in_stock' AND d.paired_pc_id IS NULL
                ORDER BY d.id DESC";
        return $this->fetchAll($sql);
    }

    public function getAvailableMonitors(): array {
        return $this->fetchAll(
            "SELECT id, device_code, type, brand, model, serial_number
             FROM {$this->table}
             WHERE status = 'in_stock'
               AND paired_pc_id IS NULL
               AND LOWER(TRIM(type)) IN ('mh', 'màn hình', 'monitor', 'màn hình rời')
             ORDER BY id DESC"
        );
    }

    /**
     * Lấy danh sách thiết bị đang "Cấp phát" (allocated) để chuyển giao hoặc thu hồi
     */
    public function getAllocatedDevices(?int $employeeId = null): array {
        $where = "WHERE d.status = 'allocated'";
        $params = [];
        if ($employeeId !== null) {
            $where .= " AND d.current_employee_id = :emp_id";
            $params['emp_id'] = $employeeId;
        }
        $sql = "SELECT d.id, d.device_code, d.type, d.brand, d.model, d.current_employee_id, d.current_department_id, d.paired_pc_id,
                       e.fullname AS employee_name, dep.name AS department_name
                FROM {$this->table} d
                LEFT JOIN employees e ON d.current_employee_id = e.id
                LEFT JOIN departments dep ON d.current_department_id = dep.id
                {$where}
                ORDER BY d.id DESC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Tìm thiết bị cho dropdown tải dần theo phạm vi (in_stock, allocated, allocated_pc, all)
     */
    public function searchForSelect(string $scope = 'all', string $keyword = '', ?int $employeeId = null, int $limit = 20, int $offset = 0): array {
        $where = [];
        $params = [];

        if ($scope === 'in_stock') {
            $where[] = "d.status = 'in_stock' AND d.paired_pc_id IS NULL";
        } elseif ($scope === 'allocated_pc') {
            $where[] = "d.status = 'allocated' AND LOWER(TRIM(d.type)) = 'pc'";
        } elseif ($scope === 'allocated') {
            $where[] = "d.status = 'allocated'";
        }

        if ($employeeId !== null && $employeeId > 0) {
            $where[] = 'd.current_employee_id = :employee_id';
            $params['employee_id'] = $employeeId;
        }

        if (trim($keyword) !== '') {
            $term = '%' . trim($keyword) . '%';
            $likeParts = [
                'CAST(d.id AS CHAR) LIKE :kw_id',
                'd.device_code LIKE :kw_code',
                'd.type LIKE :kw_type',
                'd.brand LIKE :kw_brand',
                'd.model LIKE :kw_model',
                'd.serial_number LIKE :kw_serial'
            ];
            $params['kw_id'] = $term;
            $params['kw_code'] = $term;
            $params['kw_type'] = $term;
            $params['kw_brand'] = $term;
            $params['kw_model'] = $term;
            $params['kw_serial'] = $term;

            if ($scope === 'allocated' || $scope === 'allocated_pc') {
                $likeParts[] = 'e.fullname LIKE :kw_employee';
                $params['kw_employee'] = $term;
            }

            $where[] = '(' . implode(' OR ', $likeParts) . ')';
        }

        $limit = max(1, min(50, $limit));
        $offset = max(0, $offset);
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $sql = "SELECT d.id, d.device_code, d.type, d.brand, d.model, d.serial_number, d.status,
                       d.current_employee_id, d.current_department_id, d.paired_pc_id,
                       e.fullname AS employee_name, dep.name AS department_name,
                       s.ram_gb
                FROM {$this->table} d
                LEFT JOIN device_specs s ON d.id = s.device_id
                LEFT JOIN employees e ON d.current_employee_id = e.id
                LEFT JOIN departments dep ON d.current_department_id = dep.id
                {$whereClause}
                ORDER BY d.id DESC
                LIMIT {$limit} OFFSET {$offset}";

        return $this->fetchAll($sql, $params);
    }

    public function getTypeCounts(array $filters = []): array {
        [$whereClause, $params] = $this->buildFilterConditions($filters);
        $rows = $this->fetchAll(
            "SELECT d.type, COUNT(*) AS total
             FROM {$this->table} d
             LEFT JOIN device_specs s ON d.id = s.device_id
             {$whereClause}
             GROUP BY d.type",
            $params
        );

        $counts = ['total' => 0, 'pc' => 0, 'laptop' => 0, 'monitor' => 0, 'other' => 0];
        foreach ($rows as $row) {
            $type = (string)($row['type'] ?? '');
            $count = (int)$row['total'];
            $counts['total'] += $count;

            if (self::isPcType($type)) {
                $counts['pc'] += $count;
            } elseif (strcasecmp(trim($type), 'Laptop') === 0) {
                $counts['laptop'] += $count;
            } elseif (self::isMonitorType($type)) {
                $counts['monitor'] += $count;
            } else {
                $counts['other'] += $count;
            }
        }

        return $counts;
    }

    /**
     * Thống kê tổng quan cho Dashboard
     */
    public function getDashboardStats(): array {
        $total = $this->count("SELECT COUNT(*) FROM {$this->table}");
        $inStock = $this->count("SELECT COUNT(*) FROM {$this->table} WHERE status = 'in_stock'");
        $allocated = $this->count("SELECT COUNT(*) FROM {$this->table} WHERE status = 'allocated'");
        $maintenance = $this->count("SELECT COUNT(*) FROM {$this->table} WHERE status = 'maintenance'");
        $liquidated = $this->count("SELECT COUNT(*) FROM {$this->table} WHERE status = 'liquidated'");
        
        $pcCount = $this->count("SELECT COUNT(*) FROM {$this->table} WHERE type = 'PC'");
        $laptopCount = $this->count("SELECT COUNT(*) FROM {$this->table} WHERE type = 'Laptop'");
        $otherCount = $this->count("SELECT COUNT(*) FROM {$this->table} WHERE type NOT IN ('PC', 'Laptop') OR type IS NULL");

        $overdueLoans = $this->count("SELECT COUNT(*) FROM {$this->table} WHERE is_temporary = 1 AND status = 'allocated' AND expected_return_date < CURDATE()");
        $expiringWarranty = $this->count("SELECT COUNT(*) FROM {$this->table} WHERE warranty_expiry IS NOT NULL AND warranty_expiry >= CURDATE() AND warranty_expiry <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)");

        return [
            'total'             => $total,
            'in_stock'          => $inStock,
            'allocated'         => $allocated,
            'maintenance'       => $maintenance,
            'liquidated'        => $liquidated,
            'pc_count'          => $pcCount,
            'laptop_count'      => $laptopCount,
            'other_count'       => $otherCount,
            'overdue_loans'     => $overdueLoans,
            'expiring_warranty' => $expiringWarranty
        ];
    }

    /**
     * Thống kê số thiết bị theo từng phòng ban
     */
    public function getDevicesByDepartment(): array {
        $sql = "SELECT dep.id AS department_id, dep.name AS department_name, dep.code AS department_code, COUNT(dev.id) AS device_count
                FROM departments dep
                LEFT JOIN devices dev ON dep.id = dev.current_department_id AND dev.status = 'allocated'
                GROUP BY dep.id, dep.name, dep.code
                ORDER BY device_count DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Danh sách thiết bị cấp tạm quá hạn trả
     */
    public function getOverdueDevices(): array {
        $sql = "SELECT d.*, e.fullname AS employee_name, e.phone AS employee_phone, dep.name AS department_name
                FROM {$this->table} d
                LEFT JOIN employees e ON d.current_employee_id = e.id
                LEFT JOIN departments dep ON d.current_department_id = dep.id
                WHERE d.is_temporary = 1 AND d.status = 'allocated' AND d.expected_return_date < CURDATE()
                ORDER BY d.expected_return_date ASC";
        return $this->fetchAll($sql);
    }

    /**
     * Danh sách thiết bị sắp hết hạn bảo hành (30 ngày)
     */
    public function getExpiringWarrantyDevices(int $days = 30): array {
        $sql = "SELECT d.*, DATEDIFF(d.warranty_expiry, CURDATE()) AS days_left
                FROM {$this->table} d
                WHERE d.warranty_expiry IS NOT NULL 
                  AND d.warranty_expiry >= CURDATE() 
                  AND d.warranty_expiry <= DATE_ADD(CURDATE(), INTERVAL :days DAY)
                ORDER BY d.warranty_expiry ASC";
        return $this->fetchAll($sql, ['days' => $days]);
    }

    /**
     * Cập nhật trạng thái và người sử dụng của thiết bị
     */
    public function updateStatusAndAssignee(int $id, string $status, ?int $employeeId, ?int $departmentId, int $isTemporary = 0, ?string $returnDate = null, ?string $condition = null): bool {
        $fields = [
            'status = :status',
            'current_employee_id = :employee_id',
            'current_department_id = :department_id',
            'is_temporary = :is_temporary',
            'expected_return_date = :expected_return_date'
        ];
        $params = [
            'id'                   => $id,
            'status'               => $status,
            'employee_id'          => $employeeId,
            'department_id'        => $departmentId,
            'is_temporary'         => $isTemporary,
            'expected_return_date' => $returnDate
        ];

        if ($condition !== null) {
            $fields[] = 'condition_state = :condition_state';
            $params['condition_state'] = $condition;
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        return (bool)$this->query($sql, $params);
    }
}
