<?php

declare(strict_types=1);

// Практика 4. Создание администратора портала

$config = require __DIR__ . '/../config/local.php';

$pdo = new PDO(
    "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4",
    $config['user'],
    $config['pass'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

// Получение идентификатора роли администратора
$roleId = $pdo->query(
    "SELECT id FROM roles WHERE name = 'admin'"
)->fetchColumn();

if ($roleId === false) {
    throw new RuntimeException('Роль admin не найдена.');
}

// Хеширование учебного пароля
$passwordHash = password_hash('Demo77', PASSWORD_DEFAULT);

// Создание или обновление администратора
$stmt = $pdo->prepare(
    'INSERT INTO users
        (login, password_hash, full_name, phone, email, role_id)
    VALUES
        (:login, :hash, :name, :phone, :email, :role)
    ON DUPLICATE KEY UPDATE
        password_hash = :new_hash,
        role_id = :new_role'
);

$stmt->execute([
    'login' => 'Conf2027',
    'hash' => $passwordHash,
    'name' => 'Администратор портала',
    'phone' => '8(900)000-00-00',
    'email' => 'admin@example.com',
    'role' => $roleId,
    'new_hash' => $passwordHash,
    'new_role' => $roleId
]);

echo "Администратор Conf2027 создан или обновлён." . PHP_EOL;