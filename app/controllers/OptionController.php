<?php
/**
 * File: app/controllers/OptionController.php
 * API JSON phục vụ tải dần các dropdown dài (nhân viên, thiết bị)
 */

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../models/Employee.php';
require_once __DIR__ . '/../models/Device.php';

class OptionController extends Controller {
    private Employee $empModel;
    private Device $deviceModel;

    public function __construct() {
        Auth::requireLogin();
        $this->empModel = new Employee();
        $this->deviceModel = new Device();
    }

    public function employees(): void {
        $limit = $this->pageSize();
        $offset = $this->offset();
        $departmentId = (int)$this->get('department_id', 0);
        $status = trim((string)$this->get('status', ''));

        $rows = $this->empModel->searchForSelect(
            trim((string)$this->get('q', '')),
            $departmentId > 0 ? $departmentId : null,
            $status !== '' ? $status : null,
            $limit + 1,
            $offset
        );

        $hasMore = count($rows) > $limit;
        if ($hasMore) {
            array_pop($rows);
        }

        $items = array_map(function (array $row): array {
            return [
                'id'              => (int)$row['id'],
                'fullname'        => $row['fullname'],
                'code'            => $row['code'],
                'department_id'   => (int)$row['department_id'],
                'department_name' => $row['department_name'],
                'label_full'      => $row['fullname'] . ' (' . $row['code'] . ' - ' . $row['department_name'] . ')',
                'label_compact'   => $row['fullname'] . ' (' . $row['code'] . ')'
            ];
        }, $rows);

        $this->json(['items' => $items, 'has_more' => $hasMore]);
    }

    public function devices(): void {
        $limit = $this->pageSize();
        $offset = $this->offset();
        $scope = (string)$this->get('scope', 'all');
        if (!in_array($scope, ['in_stock', 'allocated', 'allocated_pc', 'all'], true)) {
            $scope = 'all';
        }
        $employeeId = (int)$this->get('employee_id', 0);

        $rows = $this->deviceModel->searchForSelect(
            $scope,
            trim((string)$this->get('q', '')),
            $employeeId > 0 ? $employeeId : null,
            $limit + 1,
            $offset
        );

        $hasMore = count($rows) > $limit;
        if ($hasMore) {
            array_pop($rows);
        }

        $variant = (string)$this->get('variant', '');
        $items = array_map(function (array $row) use ($scope, $variant): array {
            return [
                'id'            => (int)$row['id'],
                'label'         => $this->deviceLabel($row, $scope, $variant),
                'type'          => $row['type'],
                'employee_id'   => $row['current_employee_id'] !== null ? (int)$row['current_employee_id'] : null,
                'department_id' => $row['current_department_id'] !== null ? (int)$row['current_department_id'] : null,
                'paired_pc_id'  => $row['paired_pc_id'] !== null ? (int)$row['paired_pc_id'] : null
            ];
        }, $rows);

        $this->json(['items' => $items, 'has_more' => $hasMore]);
    }

    private function pageSize(): int {
        $limit = (int)$this->get('limit', 20);
        return $limit > 0 ? min($limit, 50) : 20;
    }

    private function offset(): int {
        return max(0, (int)$this->get('offset', 0));
    }

    private function deviceLabel(array $row, string $scope, string $variant): string {
        $base = 'STT ' . (int)$row['id'] . ' - ' . trim(
            (string)($row['type'] ?? '') . ' ' . (string)($row['brand'] ?? '') . ' ' . (string)($row['model'] ?? '')
        );

        if ($scope === 'in_stock') {
            return $base . (!empty($row['ram_gb']) ? ' (RAM ' . (int)$row['ram_gb'] . 'GB)' : '');
        }

        if ($scope === 'allocated_pc') {
            $name = trim((string)($row['brand'] ?? '') . ' ' . (string)($row['model'] ?? ''));
            return 'PC #' . (int)$row['id'] . ' - ' . $name . ' - Đang cấp: ' . ($row['employee_name'] ?: 'Chưa rõ');
        }

        if ($scope === 'allocated') {
            $label = $base;
            if (!empty($row['paired_pc_id'])) {
                $label .= ' - Ghép PC #' . (int)$row['paired_pc_id'];
            }
            return $label . ' - Đang cấp: ' . ($row['employee_name'] ?: 'Chưa rõ');
        }

        if ($variant === 'filter') {
            return $base;
        }

        $statusLabel = match ($row['status']) {
            'in_stock' => 'Trong kho',
            'allocated' => 'Đang cấp phát',
            'maintenance' => 'Bảo trì',
            'liquidated' => 'Thanh lý',
            default => (string)$row['status']
        };

        return $base . ' (Hiện trạng: ' . $statusLabel . ')';
    }
}
