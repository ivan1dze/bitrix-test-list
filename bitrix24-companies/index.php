<?php

$config = require __DIR__ . '/config.php';

if (empty($config['WEBHOOK_URL'])) {
    die("Webhook URL не указан\n");
}

$webhook = rtrim($config['WEBHOOK_URL'], '/') . '/';

$companies = [];
$start = 0;

do {
    $url = $webhook . 'crm.company.list.json';

    $query = [
        'order'  => ['ID' => 'ASC'],
        'select' => ['ID', 'TITLE'],
        'start'  => $start
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($query),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        curl_close($ch);
        die("Ошибка cURL\n");
    }

    curl_close($ch);

    $data = json_decode($response, true);

    if (!isset($data['result'])) {
        die("Некорректный ответ Bitrix24\n");
    }

    $companies = array_merge($companies, $data['result']);
    $start = $data['next'] ?? null;

} while ($start !== null && count($companies) < 10000);

// ВЫВОД РЕЗУЛЬТАТА
header('Content-Type: application/json; charset=utf-8');
echo json_encode($companies, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);


