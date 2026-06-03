<?php
session_start();
header('Content-Type: application/json');

/*----------------------------------------
  LOAD .env FILE
----------------------------------------*/
function load_env($file = __DIR__ . '/.env') {
    if (!file_exists($file)) return [];

    $env = [];
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (trim($line) === '' || $line[0] === '#') continue;
        if (!str_contains($line, '=')) continue;

        list($key, $value) = explode('=', $line, 2);
        $env[trim($key)] = trim($value);
    }
    return $env;
}

$env = load_env();
$API_KEY = $env['GEMINI_API_KEY'] ?? '';
$MODEL   = $env['GEMINI_MODEL'] ?? 'gemini-2.5-flash';

if (!$API_KEY) {
    echo json_encode(['success' => false, 'error' => 'Gemini API key missing in .env']);
    exit;
}

/*----------------------------------------
  READ USER INPUT
----------------------------------------*/
$input = json_decode(file_get_contents("php://input"), true);

if (isset($input['clear'])) {
    unset($_SESSION['chat_history']);
    echo json_encode(['success' => true]);
    exit;
}

$user_msg = trim($input['message'] ?? '');
if ($user_msg === '') {
    echo json_encode(['success' => false, 'error' => 'Empty message']);
    exit;
}

/*----------------------------------------
  SAVE CHAT HISTORY
----------------------------------------*/
if (!isset($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [];
}

$_SESSION['chat_history'][] = ["role" => "user", "text" => $user_msg];

/*----------------------------------------
  BUILD PROMPT
----------------------------------------*/
$prompt = "";
foreach ($_SESSION['chat_history'] as $msg) {
    $prompt .= ucfirst($msg['role']) . ": " . $msg['text'] . "\n";
}
$prompt .= "Assistant: ";

/*----------------------------------------
  FINAL PAYLOAD (Correct Gemini Format)
----------------------------------------*/
$payload = [
    "contents" => [
        [
            "role" => "user",
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ]
];

$url = "https://generativelanguage.googleapis.com/v1beta/models/$MODEL:generateContent?key=$API_KEY";

/*----------------------------------------
  CURL REQUEST
----------------------------------------*/
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

/*----------------------------------------
  PARSE GEMINI RESPONSE (LATEST FORMAT)
----------------------------------------*/
$reply = "";

if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
    $reply = $data['candidates'][0]['content']['parts'][0]['text'];
}
elseif (isset($data['candidates'][0]['content'][0]['parts'][0]['text'])) {
    $reply = $data['candidates'][0]['content'][0]['parts'][0]['text'];
}
elseif (isset($data['candidates'][0]['output'])) { 
    $reply = $data['candidates'][0]['output']; 
}
else {
    $reply = "Sorry, I couldn't understand the response.";
}

/*----------------------------------------
  SAVE ASSISTANT RESPONSE
----------------------------------------*/
$_SESSION['chat_history'][] = ["role" => "assistant", "text" => $reply];

/*----------------------------------------
  SEND OUTPUT
----------------------------------------*/
echo json_encode([
    "success" => true,
    "reply" => $reply
]);
?>