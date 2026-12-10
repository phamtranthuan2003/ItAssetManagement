<?php
/**
 * File: app/models/Employee.php
 * Model quản lý nhân viên (employees)
 */

require_once __DIR__ . '/../../core/Model.php';

class Employee extends Model {
    protected string $table = 'employees';

    /**
     * Lấy danh sách nhân viên kèm thông tin phòng ban và số lượng thiết bị đang giữ
     */
    public function getAll(?string $status = null, ?int $departmentId = null, int $page = 1, int $perPage = 10, string $keyword = ''): array {
        $where = [];
        $params = [];
        $page = max(1, $page);
        $perPage = max(1, $perPage);
        $offset = ($page - 1) * $perPage;

        if ($status !== null && $status !== '') {
            $where[] = "e.status = :status";
            $params['status'] = $status;
        }

        if ($departmentId !== null && $departmentId > 0) {
            $where[] = "e.department_id = :department_id";
            $params['department_id'] = $departmentId;
        }

        if (trim($keyword) !== '') {
            $where[] = "(e.fullname LIKE :keyword_name OR e.code LIKE :keyword_code OR e.email LIKE :keyword_email OR e.phone LIKE :keyword_phone)";
            $searchTerm = '%' . trim($keyword) . '%';
            $params['keyword_name'] = $searchTerm;
            $params['keyword_code'] = $searchTerm;
            $params['keyword_email'] = $searchTerm;
            $params['keyword_phone'] = $searchTerm;
        }

        $whereClause = !empty($where) ? "WHERE " . implode(' AND ', $where) : "";

        $sql = "SELECT e.*, d.name AS department_name, d.code AS department_code,
                (SELECT COUNT(*) FROM devices dev WHERE dev.current_employee_id = e.id AND dev.status = 'allocated') AS held_devices_count
                FROM {$this->table} e
                JOIN departments d ON e.department_id = d.id
                {$whereClause}
                ORDER BY e.id DESC
                LIMIT {$perPage} OFFSET {$offset}";

        return $this->fetchAll($sql, $params);
    }

    public function countFiltered(?string $status = null, ?int $departmentId = null, string $keyword = ''): int {
        $where = [];
        $params = [];

        if ($status !== null && $status !== '') {
            $where[] = "status = :status";
            $params['status'] = $status;
        }

        if ($departmentId !== null && $departmentId > 0) {
            $where[] = "department_id = :department_id";
            $params['department_id'] = $departmentId;
        }

        if (trim($keyword) !== '') {
            $where[] = "(fullname LIKE :keyword_name OR code LIKE :keyword_code OR email LIKE :keyword_email OR phone LIKE :keyword_phone)";
            $searchTerm = '%' . trim($keyword) . '%';
            $params['keyword_name'] = $searchTerm;
            $params['keyword_code'] = $searchTerm;
            $params['keyword_email'] = $searchTerm;
            $params['keyword_phone'] = $searchTerm;
        }

        $whereClause = !empty($where) ? "WHERE " . implode(' AND ', $where) : "";
        return $this->count("SELECT COUNT(*) FROM {$this->table} {$whereClause}", $params);
    }

    public function getForSelect(?string $status = null): array {
        $whereClause = '';
        $params = [];
        if ($status !== null && $status !== '') {
            $whereClause = 'WHERE e.status = :status';
            $params['status'] = $status;
        }

        $sql = "SELECT e.id, e.code, e.fullname, e.department_id, e.status,
                       d.name AS department_name
                FROM {$this->table} e
                JOIN departments d ON e.department_id = d.id
                {$whereClause}
                ORDER BY e.fullname ASC, e.id ASC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Tìm nhân viên cho dropdown tải dần (keyword + phòng ban + trạng thái)
     */
    public function searchForSelect(string $keyword = '', ?int $departmentId = null, ?string $status = null, int $limit = 20, int $offset = 0): array {
        $where = [];
        $params = [];

        if ($status !== null && $status !== '') {
            $where[] = 'e.status = :status';
            $params['status'] = $status;
        }

        if ($departmentId !== null && $departmentId > 0) {
            $where[] = 'e.department_id = :department_id';
            $params['department_id'] = $departmentId;
        }

        if (trim($keyword) !== '') {
            $term = '%' . trim($keyword) . '%';
            $where[] = '(e.fullname LIKE :kw_name OR e.code LIKE :kw_code)';
            $params['kw_name'] = $term;
            $params['kw_code'] = $term;
        }

        $limit = max(1, min(50, $limit));
        $offset = max(0, $offset);
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $sql = "SELECT e.id, e.code, e.fullname, e.department_id, d.name AS department_name
                FROM {$this->table} e
                JOIN departments d ON e.department_id = d.id
                {$whereClause}
                ORDER BY e.fullname ASC, e.id ASC
                LIMIT {$limit} OFFSET {$offset}";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Tìm nhân viên theo ID kèm tên phòng ban
     */
    public function findById(int $id): ?array {
        $sql = "SELECT e.*, d.name AS department_name, d.code AS department_code 
                FROM {$this->table} e
                JOIN departments d ON e.department_id = d.id
                WHERE e.id = :id LIMIT 1";
        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Lấy danh sách thiết bị mà nhân viên này đang nắm giữ
     */
    public function getHeldDevices(int $employeeId): array {
        $sql = "SELECT dev.*, spec.cpu, spec.ram_gb, spec.ssd_capacity, spec.gpu
                FROM devices dev
                LEFT JOIN device_specs spec ON dev.id = spec.device_id
                WHERE dev.current_employee_id = :employee_id AND dev.status = 'allocated'
                ORDER BY dev.id DESC";
        return $this->fetchAll($sql, ['employee_id' => $employeeId]);
    }

    /**
     * Thêm mới nhân viên
     */
    public function create(array $data): int {
        do {
            $code = 'NV' . strtoupper(bin2hex(random_bytes(9)));
        } while ($this->isCodeExists($code));

        $sql = "INSERT INTO {$this->table} (code, fullname, email, phone, department_id, position, status)
                VALUES (:code, :fullname, :email, :phone, :department_id, :position, :status)";
        $this->query($sql, [
            'code'          => $code,
            'fullname'      => trim($data['fullname']),
            'email'         => trim($data['email'] ?? ''),
            'phone'         => trim($data['phone'] ?? ''),
            'department_id' => (int)$data['department_id'],
            'position'      => trim($data['position'] ?? ''),
            'status'        => $data['status'] ?? 'working'
        ]);
        return $this->lastInsertId();
    }

    /**
     * Cập nhật thông tin nhân viên
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE {$this->table} 
                SET code = COALESCE(:code, code), fullname = :fullname, email = :email, phone = :phone,
                    department_id = :department_id, position = :position, status = :status
                WHERE id = :id";
        return (bool)$this->query($sql, [
            'id'            => $id,
            'code'          => isset($data['code']) ? strtoupper(trim($data['code'])) : null,
            'fullname'      => trim($data['fullname']),
            'email'         => trim($data['email'] ?? ''),
            'phone'         => trim($data['phone'] ?? ''),
            'department_id' => (int)$data['department_id'],
            'position'      => trim($data['position'] ?? ''),
            'status'        => $data['status']
        ]);
    }

    /**
     * STT (ID) dự kiến của nhân viên sắp được thêm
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
     * Xóa nhân viên (chỉ khi không còn giữ thiết bị nào)
     */
    public function delete(int $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return (bool)$this->query($sql, ['id' => $id]);
    }

    /**
     * Kiểm tra mã nhân viên đã tồn tại chưa
     */
    public function isCodeExists(string $code, int $excludeId = 0): bool {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE code = :code AND id != :excludeId";
        return (bool)$this->count($sql, ['code' => $code, 'excludeId' => $excludeId]);
    }
}
