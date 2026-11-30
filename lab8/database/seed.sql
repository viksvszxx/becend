USE windows_commands;

INSERT IGNORE INTO categories (id, name) VALUES
    (1, 'Файли і папки'),
    (2, 'Мережа'),
    (3, 'Система');

INSERT IGNORE INTO commands (id, name, category_id, description, syntax, screenshot)
VALUES
    (1, 'dir', 1, 'Показує вміст папки', 'dir [шлях] [/a] [/s]', NULL),
    (2, 'ipconfig', 2, 'Показує налаштування мережевих адаптерів', 'ipconfig [/all] [/release] [/renew]', NULL),
    (3, 'ping', 2, 'Перевіряє доступність вузла', 'ping [-n кількість] адреса', NULL),
    (4, 'tasklist', 3, 'Показує список запущених процесів', 'tasklist [/svc] [/fi фільтр]', NULL);

INSERT IGNORE INTO examples (id, command_id, description, code) VALUES
    (1, 1, 'Показати всі файли включно з прихованими', 'dir C:\\Users /a'),
    (2, 2, 'Повна інформація про адаптери', 'ipconfig /all'),
    (3, 2, 'Оновити IP-адресу', 'ipconfig /renew'),
    (4, 3, 'Надіслати 4 запити до google.com', 'ping -n 4 google.com'),
    (5, 4, 'Показати процеси разом зі службами', 'tasklist /svc');
