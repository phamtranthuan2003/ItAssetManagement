-- Cho phép xóa tài khoản users dù đã có phiếu/bảo trì/lịch sử thao tác.
-- Dữ liệu nghiệp vụ được giữ lại, cột người thực hiện chuyển thành NULL.

ALTER TABLE device_history MODIFY performed_by INT(11) NULL;
ALTER TABLE tickets MODIFY created_by INT(11) NULL;
ALTER TABLE maintenances MODIFY created_by INT(11) NULL;

ALTER TABLE device_history DROP FOREIGN KEY fk_dh_user;
ALTER TABLE device_history
    ADD CONSTRAINT fk_dh_user FOREIGN KEY (performed_by) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE SET NULL;

ALTER TABLE maintenances DROP FOREIGN KEY fk_maint_user;
ALTER TABLE maintenances
    ADD CONSTRAINT fk_maint_user FOREIGN KEY (created_by) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE SET NULL;

ALTER TABLE tickets DROP FOREIGN KEY fk_tick_user;
ALTER TABLE tickets
    ADD CONSTRAINT fk_tick_user FOREIGN KEY (created_by) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE SET NULL;
