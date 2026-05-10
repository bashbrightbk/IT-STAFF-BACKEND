<?php
require_once 'config.php';

$data = getInputData();

if (empty($data['id'])) {
    sendResponse(['error' => 'Profile ID required'], 400);
}

$conn = getConnection();
$stmt = $conn->prepare("DELETE FROM staff_profiles WHERE id = ?");
$stmt->bind_param("i", $data['id']);

if ($stmt->execute()) {
    sendResponse(['success' => true, 'message' => 'Profile deleted']);
} else {
    sendResponse(['error' => 'Delete failed'], 500);
}

$stmt->close();
$conn->close();
?>