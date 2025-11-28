<?php
declare(strict_types=1);

ob_start();
error_reporting(E_ALL);
ini_set('display_errors', '0');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

$api_key = "AIzaSyDPEAXIYWe0D-Up4K0tKvxD89kbHMT-CEw";  // Replace with your API key

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=$api_key";

// -- Functions --
function respondWithJson(array $payload, int $statusCode = 200): void {
    if (ob_get_length() !== false && ob_get_length() > 0) {
        ob_clean();
    }
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function respondWithError(string $message, int $statusCode = 400): void {
    respondWithJson(['error' => $message], $statusCode);
}

// -- Error Handlers --
set_exception_handler(function () {
    respondWithError('Server error. Please try again later.', 500);
});

set_error_handler(function () {
    respondWithError('Server error. Please try again later.', 500);
});

register_shutdown_function(function () {
    $lastError = error_get_last();
    if ($lastError !== null && in_array($lastError['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        respondWithError('Server error. Please try again later.', 500);
    }
});

// OPTIONS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    respondWithJson(['status' => 'ok']);
}

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respondWithError('Only POST requests are allowed.', 405);
}

// Read JSON
$input = json_decode(file_get_contents("php://input") ?: '', true);

if (!isset($input['message'])) {
    respondWithError('Invalid input.', 400);
}

$user_message = trim($input['message']);

if ($user_message === '') {
    respondWithError('Message cannot be empty.', 400);
}

// Build API request payload
$data = [
    "contents" => [[
        "parts" => [
            ["text" => $user_message]
        ]
    ]]
];

// -- cURL Request --
$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_TIMEOUT => 15,

    // SSL FIX
    CURLOPT_CAINFO => "C:/xampp/php/extras/ssl/cacert.pem",
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);

curl_close($ch);

// Handle cURL errors
if ($response === false) {
    respondWithError("cURL error: $curl_error", 500);
}

if ($http_code >= 400) {
    respondWithError("Gemini API error (HTTP $http_code): $response", 500);
}

$response_data = json_decode($response, true);

if (!isset($response_data['candidates'][0]['content']['parts'][0]['text'])) {
    respondWithError("Unexpected API response format.", 500);
}

$ai_response = $response_data['candidates'][0]['content']['parts'][0]['text'];

respondWithJson(['response' => trim($ai_response)]);
