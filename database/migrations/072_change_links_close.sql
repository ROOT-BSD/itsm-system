-- Запити на зміни: прив'язка до проєкту й задачі, статус «Закрито» (після виконання/відкату/відхилення).
ALTER TABLE change_requests
    MODIFY COLUMN status ENUM('draft','pending','approved','rejected','in_progress','implemented','rolled_back','cancelled','closed') NOT NULL DEFAULT 'draft',
    ADD COLUMN project_id INT NULL AFTER ticket_id,
    ADD COLUMN task_id INT NULL AFTER project_id,
    ADD COLUMN closed_at DATETIME NULL AFTER finished_at,
    ADD CONSTRAINT fk_change_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL,
    ADD CONSTRAINT fk_change_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE SET NULL,
    ADD KEY idx_change_project (project_id),
    ADD KEY idx_change_task (task_id);
