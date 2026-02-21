<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

header('Content-Type: application/json');

$response = [
    'base_url' => request()->getBaseUrl(),
    'root' => request()->root(),
    'scheme' => request()->getScheme(),
    'host' => request()->getHost(),
    'port' => request()->getPort(),
    'path' => request()->getPath(),
    'query' => request()->getQueryString(),
    'method' => request()->getMethod(),
    'is_json' => request()->isJson(),
    'expects_json' => request()->expectsJson(),
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
