<?php
// Путь к папке с данными
define('DATA_PATH', __DIR__ . '/data/');

// Создаем папку если нет
if (!file_exists(DATA_PATH)) {
    mkdir(DATA_PATH, 0777, true);
}

// Чтение из JSON
function readData($filename) {
    $file = DATA_PATH . $filename . '.json';
    if (!file_exists($file)) return [];
    $content = file_get_contents($file);
    return json_decode($content, true) ?: [];
}

// Запись в JSON
function writeData($filename, $data) {
    file_put_contents(DATA_PATH . $filename . '.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Получение следующего ID
function getNextId($entity) {
    $ids = readData('next_ids');
    if (!isset($ids[$entity])) $ids[$entity] = 1;
    $id = $ids[$entity];
    $ids[$entity]++;
    writeData('next_ids', $ids);
    return $id;
}

// Инициализация начальных данных (только если файлов нет)
if (!file_exists(DATA_PATH . 'tariffs.json')) {
    writeData('tariffs', [
        ['id' => 1, 'name' => 'Эконом', 'min_price' => 100],
        ['id' => 2, 'name' => 'Комфорт', 'min_price' => 150],
        ['id' => 3, 'name' => 'Минивэн', 'min_price' => 200],
        ['id' => 4, 'name' => 'Бизнес', 'min_price' => 300],
        ['id' => 5, 'name' => 'Детский', 'min_price' => 180]
    ]);
    
    // МНОГО ВОДИТЕЛЕЙ (6 штук)
    writeData('drivers', [
        ['id' => 1, 'full_name' => 'Иванов Иван', 'car_model' => 'Hyundai Solaris', 'car_number' => 'А123ВВ77', 'rating' => 4.9, 'is_online' => true],
        ['id' => 2, 'full_name' => 'Петров Петр', 'car_model' => 'Kia Rio', 'car_number' => 'В456СС78', 'rating' => 4.8, 'is_online' => true],
        ['id' => 3, 'full_name' => 'Сидоров Алексей', 'car_model' => 'Toyota Camry', 'car_number' => 'Е789КК99', 'rating' => 4.95, 'is_online' => true],
        ['id' => 4, 'full_name' => 'Кузнецов Дмитрий', 'car_model' => 'Skoda Octavia', 'car_number' => 'К012ММ11', 'rating' => 4.7, 'is_online' => true],
        ['id' => 5, 'full_name' => 'Михайлов Сергей', 'car_model' => 'Renault Logan', 'car_number' => 'Н345РР22', 'rating' => 4.6, 'is_online' => true],
        ['id' => 6, 'full_name' => 'Волков Андрей', 'car_model' => 'Ford Focus', 'car_number' => 'С678ТТ33', 'rating' => 4.85, 'is_online' => true]
    ]);
    
    writeData('users', []);
    writeData('clients', []);
    writeData('orders', []);
    writeData('next_ids', ['user' => 1, 'client' => 1, 'order' => 1]);
}
?>