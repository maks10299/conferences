-- Практика 4. Заполнение справочников

USE conference_portal;

-- Роли пользователей
INSERT INTO roles (name) VALUES
    ('user'),
    ('admin');

-- Помещения
INSERT INTO rooms (name) VALUES
    ('Аудитория'),
    ('Коворкинг'),
    ('Кинозал');

-- Способы оплаты
INSERT INTO payment_methods (name) VALUES
    ('При очном посещении'),
    ('Переводом по СБП');

-- Статусы заявок
INSERT INTO statuses (name) VALUES
    ('Новая'),
    ('Мероприятие назначено'),
    ('Завершено');