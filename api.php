<?php
header('Content-Type: application/json');

$dataFile = 'data.json';
$messages = json_decode(file_get_contents($dataFile), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newMessage = [
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'message' => $_POST['message'] ?? ''
    ];
    $messages['contacts'][] = $newMessage;
    file_put_contents($dataFile, json_encode($messages, JSON_PRETTY_PRINT));
    echo json_encode(['status' => 'success', 'message' => 'Mesaj salvat!']);
} else {
    echo json_encode($messages);
}
?>