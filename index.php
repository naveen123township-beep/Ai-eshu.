<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Get the user prompt
$text = isset($_GET['text']) ? $_GET['text'] : 'Hello';

// Connect to DeepSeek (Example Proxy Logic)
// This mirrors the JSON structure you showed me
$response = [
    "reply" => "Eshu CODEX says: " . $text . ". How can I help you today? 😊",
    "the_owner" => "Yousuf",
    "time" => date("Y-m-d H:i:s")
];

echo json_encode($response);
?>
