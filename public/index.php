<?php

declare(strict_types=1);

use App\Db;

require __DIR__ . '/../src/bootstrap.php';

$title = 'Конференции.РФ';
$rooms = [];
$error = null;

// Получение списка помещений из базы данных
try {
    $rooms = Db::pdo()
        ->query('SELECT name FROM rooms ORDER BY id')
        ->fetchAll();
} catch (PDOException $exception) {
    $error = 'Не удалось получить данные. Проверьте подключение к базе.';
}

// Подключение общей шапки
require __DIR__ . '/../views/header.php';
?>

<section class="hero">
    <h1>Бронирование помещений для конференций</h1>

    <p class="hero-description">
        Выберите подходящее помещение для проведения
        вашего мероприятия.
    </p>
</section>

<section class="rooms-section">

    <h2>Доступные помещения</h2>

    <?php if ($error !== null): ?>

        <div class="alert alert-error" role="alert">
            <?= e($error) ?>
        </div>

    <?php elseif (empty($rooms)): ?>

        <p class="empty-message">
            В данный момент нет доступных помещений.
        </p>

    <?php else: ?>

        <ul class="rooms-list">
            <?php foreach ($rooms as $room): ?>

                <li class="room-card">
                    <div class="room-icon" aria-hidden="true"></div>

                    <h3 class="room-title">
                        <?= e($room['name']) ?>
                    </h3>
                </li>

            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../views/footer.php'; ?>