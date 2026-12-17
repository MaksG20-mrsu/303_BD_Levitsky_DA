<?php
$db = new PDO('sqlite:sto.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Получаем список мастеров для выпадающего списка
$masters = $db->query("SELECT master_id, full_name FROM master ORDER BY full_name")->fetchAll(PDO::FETCH_ASSOC);

// Получаем выбранного мастера из GET-запроса
$selectedMasterId = isset($_GET['master_id']) ? (int)$_GET['master_id'] : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Услуги мастеров СТО</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        select { padding: 5px; font-size: 16px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Список услуг мастеров СТО</h1>
    
    <form method="GET">
        <label for="master_id">Выберите мастера:</label>
        <select name="master_id" id="master_id" onchange="this.form.submit()">
            <option value="0">Все мастера</option>
            <?php foreach ($masters as $master): ?>
                <option value="<?= $master['master_id'] ?>" <?= ($master['master_id'] == $selectedMasterId) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($master['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php
    // Формируем запрос в зависимости от выбора
    if ($selectedMasterId > 0) {
        $stmt = $db->prepare("SELECT m.full_name, s.name, s.price, w.work_date 
                              FROM work w
                              JOIN master m ON w.master_id = m.master_id
                              JOIN service s ON w.service_id = s.service_id
                              WHERE m.master_id = ?
                              ORDER BY s.name");
        $stmt->execute([$selectedMasterId]);
    } else {
        $stmt = $db->query("SELECT m.full_name, s.name, s.price, w.work_date 
                            FROM work w
                            JOIN master m ON w.master_id = m.master_id
                            JOIN service s ON w.service_id = s.service_id
                            ORDER BY m.full_name, s.name");
    }
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <?php if (empty($results)): ?>
        <p>Нет данных для отображения.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Мастер</th>
                    <th>Услуга</th>
                    <th>Стоимость</th>
                    <th>Дата выполнения</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['full_name']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= number_format($row['price'], 2, '.', ' ') ?> руб.</td>
                        <td><?= htmlspecialchars($row['work_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>