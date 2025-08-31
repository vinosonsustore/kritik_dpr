<?php
require __DIR__ . '/config.php';
header("Content-Type: application/json");

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/api', '', $uri);
$method = $_SERVER['REQUEST_METHOD'];

if ($path === '/kritik' && $method === 'GET') {
    $ch = curl_init(SUPABASE_URL . '/rest/v1/komentar?select=*&order=id.desc');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'apikey: ' . SUPABASE_SERVICE_KEY,
        'Authorization: Bearer ' . SUPABASE_SERVICE_KEY
    ]);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    http_response_code($http_code);
    echo $response;
    exit;
}

if ($path === '/kritik' && $method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $konten = $input['konten'] ?? '';
    $ch = curl_init(SUPABASE_URL . '/rest/v1/komentar');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'apikey: ' . SUPABASE_SERVICE_KEY,
        'Authorization: Bearer ' . SUPABASE_SERVICE_KEY,
        'Content-Type: application/json',
        'Prefer: return=minimal'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['konten' => $konten]));
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    http_response_code($http_code);
    echo $response;
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Not Found', 'path' => $path, 'method' => $method]);