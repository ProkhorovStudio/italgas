<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: *');

$region = isset($_GET['region']) ? trim($_GET['region']) : '';
if ($region === '') {
    echo json_encode(['error' => 'Не указан регион. Используйте параметр "region" для запроса.']);
    exit;
}

function gascalc_http_get($url)
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        if ($ch === false) {
            return false;
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 20,
        ]);

        $body = curl_exec($ch);
        $ok = $body !== false && curl_errno($ch) === 0;
        curl_close($ch);

        return $ok ? $body : false;
    }

    $cmd = 'curl -fsSL --max-time 20 ' . escapeshellarg($url);
    $lines = [];
    $exitCode = 0;
    exec($cmd, $lines, $exitCode);
    if ($exitCode !== 0) {
        return false;
    }

    return implode("\n", $lines);
}

function gascalc_normalize_region_name($name)
{
    $name = trim((string)$name);
    $name = preg_replace('/[\x{00A0}\x{2000}-\x{200B}\x{202F}\x{205F}\x{3000}]/u', ' ', $name);
    $name = preg_replace('/[\x{2010}-\x{2015}\x{2212}\x{FE58}\x{FE63}\x{FF0D}]/u', '-', $name);
    $name = preg_replace('/\s*-\s*/u', '-', $name);
    $name = preg_replace('/\s+/u', ' ', $name);

    return $name;
}

$apiUrl = 'https://api.omt-consult.ru/index/regional';
$response = gascalc_http_get($apiUrl);
if ($response === false) {
    echo json_encode(['error' => 'Не удалось получить данные с API: ' . $apiUrl]);
    exit;
}

$payload = json_decode($response, true);
if (!is_array($payload) || !isset($payload['result']) || !is_array($payload['result'])) {
    echo json_encode(['error' => 'Некорректный формат ответа API.']);
    exit;
}

// Коды топлива из API:
// A0950 -> АИ-95, D0DT0 -> ДТ, P0SUG -> Газ (пропан)
$productMap = [
    'A0950' => 'АИ-95',
    'D0DT0' => 'ДТ',
    'P0SUG' => 'Газ',
];

$regionMapFile = __DIR__ . '/region_id_map.json';
$regionMap = [];
if (is_readable($regionMapFile)) {
    $loadedMap = json_decode((string)file_get_contents($regionMapFile), true);
    if (is_array($loadedMap)) {
        foreach ($loadedMap as $id => $name) {
            $id = trim((string)$id);
            $name = trim((string)$name);
            if ($id !== '' && $name !== '') {
                $regionMap[$id] = $name;
            }
        }
    }
}

$fuelPrices = [];
$regionMapDirty = false;
foreach ($payload['result'] as $item) {
    if (!is_array($item)) {
        continue;
    }

    $regionId = isset($item['region_id']) ? trim((string)$item['region_id']) : '';
    $itemRegion = isset($item['region_name']) ? trim((string)$item['region_name']) : '';

    if ($itemRegion !== '' && $regionId !== '') {
        if (!isset($regionMap[$regionId]) || $regionMap[$regionId] !== $itemRegion) {
            $regionMap[$regionId] = $itemRegion;
            $regionMapDirty = true;
        }
    } elseif ($itemRegion === '' && $regionId !== '' && isset($regionMap[$regionId])) {
        $itemRegion = $regionMap[$regionId];
    }

    $product = isset($item['product']) ? trim((string)$item['product']) : '';
    $index = isset($item['index']) ? (float)$item['index'] : null;

    if (gascalc_normalize_region_name($itemRegion) !== gascalc_normalize_region_name($region)) {
        continue;
    }

    if (!isset($productMap[$product]) || $index === null || $index <= 0) {
        continue;
    }

    $fuelPrices[$productMap[$product]] = $index;
}

if ($regionMapDirty) {
    ksort($regionMap, SORT_NUMERIC);
    @file_put_contents(
        $regionMapFile,
        json_encode($regionMap, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        LOCK_EX
    );
}

if (empty($fuelPrices)) {
    echo json_encode([
        'error' => 'Не удалось найти цены для указанного региона в API.',
        'region' => $region,
    ]);
    exit;
}

echo json_encode([
    'region' => $region,
    'url' => $apiUrl,
    'prices' => $fuelPrices,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);