<?php
$db = new PDO('sqlite:' . __DIR__ . '/../data/sto.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $revenue_percent = (float)($_POST['revenue_percent'] ?? 30);
    $services = $_POST['services'] ?? [];

    if (!empty($full_name)) {
        try {
            $db->beginTransaction();
            
            $stmt = $db->prepare("INSERT INTO master (full_name, revenue_percent) VALUES (?, ?)");
            $stmt->execute([$full_name, $revenue_percent]);
            $master_id = $db->lastInsertId();
            
            if (!empty($services)) {
                $stmtServ = $db->prepare("INSERT INTO master_service (master_id, service_id) VALUES (?, ?)");
                foreach ($services as $service_id) {
                    $stmtServ->execute([$master_id, (int)$service_id]);
                }
            }
            
            $db->commit();
            $message = "Мастер успешно добавлен!";
        } catch (Exception $e) {
            $db->rollBack();
            $message = "Ошибка: " . $e->getMessage();
        }
    } else {
        $message = "Заполните имя мастера.";
    }
}

$servicesList = $db->query("SELECT service_id, name FROM service ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавление мастера</title>
</head>
<body>
    <h1>Добавить мастера</h1>
    <p><a href="index.php">На главную</a></p>
    <?php if ($message): ?><p><b><?= htmlspecialchars($message) ?></b></p><?php endif; ?>
    
    <form method="POST">
        <div>
            <label>ФИО мастера:</label><br>
            <input type="text" name="full_name" required>
        </div>
        <div>
            <label>Процент от выручки:</label><br>
            <input type="number" name="revenue_percent" value="30" step="0.1" min="0" max="100">
        </div>
        <div>
            <label>Услуги, которые выполняет мастер (можно выбрать несколько):</label><br>
            <select name="services[]" multiple size="5">
                <?php foreach ($servicesList as $s): ?>
                    <option value="<?= $s['service_id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <br>
        <button type="submit">Добавить</button>
    </form>
</body>
</html>