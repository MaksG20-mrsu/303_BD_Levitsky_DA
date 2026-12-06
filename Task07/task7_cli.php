<?php
// Подключение к базе данных
$db = new PDO('sqlite:sto.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Валидация ввода (если передан аргумент)
$masterId = isset($argv[1]) ? (int)$argv[1] : 0;

if ($masterId > 0) {
    // Проверка, что мастер существует
    $check = $db->prepare("SELECT COUNT(*) FROM master WHERE master_id = ?");
    $check->execute([$masterId]);
    if ($check->fetchColumn() == 0) {
        echo "Ошибка: мастера с номером $masterId не существует.\n";
        exit(1);
    }
    $query = "SELECT m.master_id, m.full_name, s.name, s.price
              FROM work w
              JOIN master m ON w.master_id = m.master_id
              JOIN service s ON w.service_id = s.service_id
              WHERE m.master_id = ?
              ORDER BY m.full_name, s.name";
    $stmt = $db->prepare($query);
    $stmt->execute([$masterId]);
} else {
    // Если аргумент не передан, выводим всех (можно запросить у пользователя)
    echo "Введите номер мастера (или нажмите Enter для всех): ";
    $input = trim(fgets(STDIN));
    $masterId = (int)$input;
    
    if ($masterId > 0) {
        $query = "SELECT m.master_id, m.full_name, s.name, s.price
                  FROM work w
                  JOIN master m ON w.master_id = m.master_id
                  JOIN service s ON w.service_id = s.service_id
                  WHERE m.master_id = ?
                  ORDER BY m.full_name, s.name";
        $stmt = $db->prepare($query);
        $stmt->execute([$masterId]);
    } else {
        $query = "SELECT m.master_id, m.full_name, s.name, s.price
                  FROM work w
                  JOIN master m ON w.master_id = m.master_id
                  JOIN service s ON w.service_id = s.service_id
                  ORDER BY m.full_name, s.name";
        $stmt = $db->query($query);
    }
}

// Вывод в виде псевдографики (таблицы)
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($results)) {
    echo "Нет данных для отображения.\n";
    exit(0);
}

// Вывод заголовка
echo str_repeat("-", 80) . "\n";
echo sprintf("%-5s | %-25s | %-30s | %-10s\n", "ID", "Мастер", "Услуга", "Стоимость");
echo str_repeat("-", 80) . "\n";

// Вывод строк
foreach ($results as $row) {
    echo sprintf("%-5d | %-25s | %-30s | %-10.2f\n", 
        $row['master_id'], 
        $row['full_name'], 
        $row['name'], 
        $row['price']
    );
}
echo str_repeat("-", 80) . "\n";
?>