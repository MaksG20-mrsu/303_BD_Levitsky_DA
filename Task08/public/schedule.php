<?php
$db = new PDO('sqlite:' . __DIR__ . '/../data/sto.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $master_id = (int)($_POST['master_id'] ?? 0);
    $weekday = (int)($_POST['weekday'] ?? 1);
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';

    if ($master_id > 0 && !empty($start_time) && !empty($end_time)) {
        try {
            $stmt = $db->prepare("INSERT INTO schedule (master_id, weekday, start_time, end_time) VALUES (?, ?, ?, ?)");
            $stmt->execute([$master_id, $weekday, $start_time, $end_time]);
            $message = "График успешно добавлен!";
        } catch (Exception $e) {
            $message = "Ошибка: " . $e->getMessage();
        }
    } else {
        $message = "Заполните все поля.";
    }
}

$masters = $db->query("SELECT master_id, full_name FROM master WHERE dismissal_date IS NULL ORDER BY full_name")->fetchAll(PDO::FETCH_ASSOC);
$weekdays = [1 => 'Понедельник', 2 => 'Вторник', 3 => 'Среда', 4 => 'Четверг', 5 => 'Пятница', 6 => 'Суббота', 7 => 'Воскресенье'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>График работы</title>
</head>
<body>
    <h1>Добавить график работы</h1>
    <p><a href="index.php">На главную</a></p>
    <?php if ($message): ?><p><b><?= htmlspecialchars($message) ?></b></p><?php endif; ?>
    
    <form method="POST">
        <div>
            <label>Мастер:</label><br>
            <select name="master_id" required>
                <option value="">Выберите мастера</option>
                <?php foreach ($masters as $m): ?>
                    <option value="<?= $m['master_id'] ?>"><?= htmlspecialchars($m['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>День недели:</label><br>
            <select name="weekday" required>
                <?php foreach ($weekdays as $num => $name): ?>
                    <option value="<?= $num ?>"><?= $name ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Начало работы:</label><br>
            <input type="time" name="start_time" required>
        </div>
        <div>
            <label>Конец работы:</label><br>
            <input type="time" name="end_time" required>
        </div>
        <br>
        <button type="submit">Добавить</button>
    </form>
</body>
</html>