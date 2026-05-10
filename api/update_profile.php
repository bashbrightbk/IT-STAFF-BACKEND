<?php
require_once 'config.php';

$data = getInputData();

if (empty($data['id'])) {
    sendResponse(['error' => 'Profile ID required'], 400);
}

$conn = getConnection();

// Check if staff ID conflicts with another profile
if (!empty($data['staffId'])) {
    $check = $conn->prepare("SELECT id FROM staff_profiles WHERE staff_id = ? AND id != ?");
    $check->bind_param("si", $data['staffId'], $data['id']);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        sendResponse(['error' => 'Staff ID already used by another profile'], 409);
    }
}

$stmt = $conn->prepare("UPDATE staff_profiles SET 
    staff_id = ?,
    full_name = ?,
    phone = ?,
    dob = ?,
    designation = ?,
    appointment_date = ?,
    qualification = ?,
    passport_photo = ?
WHERE id = ?");

$stmt->bind_param(
    "ssssssssi",
    $data['staffId'],
    $data['fullName'],
    $data['phone'],
    $data['dob'],
    $data['designation'],
    $data['appointmentDate'],
    $data['qualification'],
    $data['passportDataURL'],
    $data['id']
);

if ($stmt->execute()) {
    sendResponse(['success' => true, 'message' => 'Profile updated']);
} else {
    sendResponse(['error' => 'Update failed: ' . $stmt->error], 500);
}

$stmt->close();
$conn->close();
?>