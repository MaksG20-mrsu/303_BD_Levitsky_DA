PRAGMA foreign_keys = ON;

CREATE TABLE master (
    master_id       INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name       TEXT    NOT NULL,
    hire_date       TEXT    NOT NULL DEFAULT (date('now')),
    dismissal_date  TEXT,
    revenue_percent REAL    NOT NULL DEFAULT 30 CHECK (revenue_percent BETWEEN 0 AND 100)
);

CREATE TABLE service (
    service_id   INTEGER PRIMARY KEY AUTOINCREMENT,
    name         TEXT    NOT NULL,
    duration_min INTEGER NOT NULL CHECK (duration_min > 0),
    price        REAL    NOT NULL CHECK (price >= 0)
);

CREATE TABLE client (
    client_id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL,
    phone     TEXT
);

CREATE TABLE schedule (
    schedule_id INTEGER PRIMARY KEY AUTOINCREMENT,
    master_id   INTEGER NOT NULL REFERENCES master(master_id),
    weekday     INTEGER NOT NULL CHECK (weekday BETWEEN 1 AND 7),
    start_time  TEXT    NOT NULL,
    end_time    TEXT    NOT NULL,
    CHECK (start_time < end_time)
);

CREATE TABLE appointment (
    appointment_id       INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id            INTEGER NOT NULL REFERENCES client(client_id),
    master_id            INTEGER NOT NULL REFERENCES master(master_id),
    appointment_datetime TEXT    NOT NULL,
    status               TEXT    NOT NULL DEFAULT 'planned'
                                 CHECK (status IN ('planned','done','cancelled'))
);

CREATE TABLE appointment_service (
    appointment_id INTEGER NOT NULL REFERENCES appointment(appointment_id),
    service_id     INTEGER NOT NULL REFERENCES service(service_id),
    PRIMARY KEY (appointment_id, service_id)
);

CREATE TABLE work (
    work_id        INTEGER PRIMARY KEY AUTOINCREMENT,
    appointment_id INTEGER NOT NULL REFERENCES appointment(appointment_id),
    master_id      INTEGER NOT NULL REFERENCES master(master_id),
    service_id     INTEGER NOT NULL REFERENCES service(service_id),
    work_date      TEXT    NOT NULL DEFAULT (date('now')),
    amount         REAL    NOT NULL CHECK (amount >= 0)
);

-- Тестовые данные
INSERT INTO master (full_name, hire_date, dismissal_date, revenue_percent) VALUES
('Иванов Иван Иванович',   '2022-01-10', NULL,         40),
('Петров Пётр Петрович',   '2021-05-03', NULL,         35),
('Сидоров Сидор Сидорович','2019-09-01', '2024-06-30', 30);

INSERT INTO service (name, duration_min, price) VALUES
('Замена масла',        30, 1500),
('Диагностика',         60, 2000),
('Замена тормозных колодок', 90, 3500),
('Шиномонтаж',          45, 1200);

INSERT INTO client (full_name, phone) VALUES
('Алексеев Алексей',  '+79001112233'),
('Борисова Борислава','+79004445566'),
('Волков Владимир',   '+79007778899');

INSERT INTO schedule (master_id, weekday, start_time, end_time) VALUES
(1, 1, '09:00', '18:00'),
(1, 3, '09:00', '18:00'),
(1, 5, '09:00', '18:00'),
(2, 2, '10:00', '19:00'),
(2, 4, '10:00', '19:00'),
(3, 6, '10:00', '15:00');

INSERT INTO appointment (client_id, master_id, appointment_datetime, status) VALUES
(1, 1, '2024-03-04 10:00', 'done'),
(2, 1, '2024-03-06 12:00', 'done'),
(3, 2, '2024-03-05 11:00', 'done'),
(1, 2, '2024-03-07 15:00', 'planned');

INSERT INTO appointment_service (appointment_id, service_id) VALUES
(1, 1), (1, 2),
(2, 3),
(3, 4),
(4, 1);

INSERT INTO work (appointment_id, master_id, service_id, work_date, amount) VALUES
(1, 1, 1, '2024-03-04', 1500),
(1, 1, 2, '2024-03-04', 2000),
(2, 1, 3, '2024-03-06', 3500),
(3, 2, 4, '2024-03-05', 1200);