<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// Get parameters
$vId = isset($_GET['vId']) ? $_GET['vId'] : '';
$apiBase = isset($_GET['apiBase']) ? $_GET['apiBase'] : '';
$course_id = isset($_GET['course_id']) ? $_GET['course_id'] : '';
$refresh = isset($_GET['refresh']) ? $_GET['refresh'] : 'true';
$token = isset($_GET['token']) ? $_GET['token'] : '';

if (empty($vId)) {
    echo json_encode(["status" => 400, "message" => "Video ID is required"]);
    exit;
}

// The target Koyeb API URL - Passing token in Query String too
$targetUrl = "https://open-mora-natking151-ea9216fb.koyeb.app/appx/videos/" . $vId . "?apiBase=" . urlencode($apiBase) . "&course_id=" . urlencode($course_id) . "&refresh=" . $refresh;

if (!empty($token)) {
    $targetUrl .= "&token=" . urlencode($token);
}

// Initialize CURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $targetUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');

// Forward the Authorization Token in Header as well
if (!empty($token)) {
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: " . $token
    ]);
}

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo json_encode(["status" => 500, "message" => "Proxy Error: " . curl_error($ch)]);
} else {
    http_response_code($httpCode);
    echo $response;
}

curl_close($ch);
?>
