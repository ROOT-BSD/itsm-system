-- Особистий колір дашборду: акцентний колір у форматі #rrggbb (NULL — стандартний вигляд).
ALTER TABLE users ADD COLUMN dashboard_color VARCHAR(7) NULL;
