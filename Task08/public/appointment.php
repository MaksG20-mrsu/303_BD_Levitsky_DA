<?php
$db = new PDO('sqlite:' . __DIR__ . '/../data/sto.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = (int)($_POST['client_id'] ?? 0);
    $master_id = (int)($_POST['master_id'] ?? 0);
    $service_id = (int)($_POST['service_id'] ?? 0);
    $appointment_datetime = $_POST['appointment_datetime'] ?? '';

    if ($client_id > 0 && $master_id > 0 && $service_id > 0 && !empty($appointment_datetime)) {
        try {
            $db->beginTransaction();
            
            $stmt = $db->prepare("INSERT INTO appointment (client_id, master_id, appointment_datetime, status) VALUES (?, ?, ?, 'planned')");
            $stmt->execute([$client_id, $master_id, $appointment_datetime]);
            $appointment_id = $db->lastInsertId();
            
            $stmtServ = $db->prepare("INSERT INTO appointment_service (appointment_id, service_id) VALUES (?, ?)");
            $stmtServ->execute([$appointment_id, $service_id]);
            
            $db->commit();
            $message = "Запись успешно создана!";
        } catch (Exception $e) {
            $db->rollBack();
            $message = "Ошибка: " . $e->getMessage();
        }
    } else {
        $message = "Заполните все поля.";
    }
}

$clients = $db->query("SELECT client_id, full_name FROM client ORDER BY full_name")->fetchAll(PDO::FETCH_ASSOC);
$services = $db->query("SELECT service_id, name FROM service ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Запись к мастеру</title>
</head>
<body>
    <h1>Предварительная запись</h1>
    <p><a href="index.php">На главную</a></p>
    <?php if ($message): ?><p><b><?= htmlspecialchars($message) ?></b></p><?php endif; ?>
    
    <form method="POST">
        <div>
            <label>Клиент:</label><br>
            <select name="client_id" required>
                <option value="">Выберите клиента</option>
                <?php foreach ($clients as $c): ?>
                    <option value="<?= $c['client_id'] ?>"><?= htmlspecialchars($c['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Услуга:</label><br>
            <select name="service_id" id="service_id" required onchange="updateMasters()">
                <option value="">Выберите услугу</option>
                <?php foreach ($services as $s): ?>
                    <option value="<?= $s['service_id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Мастер (сначала выберите услугу):</label><br>
            <select name="master_id" id="master_id" required>
                <option value="">Выберите мастера</option>
            </select>
        </div>
        <div>
            <label>Дата и время записи:</label><br>
            <input type="datetime-local" name="appointment_datetime" required>
        </div>
        <br>
        <button type="submit">Записать</button>
    </form>

    <script>
        function updateMasters() {
            const serviceId = document.getElementById('service_id').value;
            const masterSelect = document.getElementById('master_id');
            masterSelect.innerHTML = '<option value="">Загрузка...</option>';

            if (!serviceId) {
                masterSelect.innerHTML = '<option value="">Выберите мастера</option>';
                return;
            }

            fetch(`get_masters.php?service_id=${serviceId}`)
                .then(response => response.json())
                .then(data => {
                    masterSelect.innerHTML = '<option value="">Выберите мастера</option>';
                    data.forEach(master => {
                        const option = document.createElement('option');
                        option.value = master.master_id;
                        option.textContent = master.full_name;
                        masterSelect.appendChild(option);
                    });
                })
                .catch(() => {
                    masterSelect.innerHTML = '<option value="">Ошибка загрузки</option>';
                });
        }
    </script>
</body>
</html>