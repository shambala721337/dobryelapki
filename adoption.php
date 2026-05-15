<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $animal = trim($_POST['animalname'] ?? 'Не указано');
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    if ($name && $phone && $email && $experience && $reason) {

        $filename = 'submissions.txt';
        $date = date('Y-m-d H:i:s');

        $data = "[$date] Питомец: $animal | Имя: $name | Телефон: $phone | Email: $email | Опыт: $experience | Причина: $reason" . PHP_EOL;

        file_put_contents($filename, $data, FILE_APPEND | LOCK_EX);

        echo json_encode([
            'status' => 'success',
            'message' => 'Заявка успешно отправлена!'
        ]);
        exit;
    }

    http_response_code(400);

    echo json_encode([
        'status' => 'error',
        'message' => 'Заполните все поля.'
    ]);
    exit;
}
?>
