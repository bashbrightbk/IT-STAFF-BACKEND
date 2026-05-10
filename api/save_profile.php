<?php
require_once 'config.php';

$data = getInputData();

// Validate required fields
$required = ['staffId', 'fullName', 'phone', 'dob', 'designation', 'appointmentDate', 'qualification', 'passportDataURL'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        sendResponse(['error' => "Missing field: $field"], 400);
    }
}

$conn = getConnection();

// Check if staff ID already exists
$check = $conn->prepare("SELECT id FROM staff_profiles WHERE staff_id = ?");
$check->bind_param("s", $data['staffId']);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    sendResponse(['error' => 'Staff ID already exists'], 409);
}

// Insert new profile
$stmt = $conn->prepare("INSERT INTO staff_profiles 
    (staff_id, full_name, phone, dob, designation, appointment_date, qualification, passport_photo) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "ssssssss",
    $data['staffId'],
    $data['fullName'],
    $data['phone'],
    $data['dob'],
    $data['designation'],
    $data['appointmentDate'],
    $data['qualification'],
    $data['passportDataURL']
);

if ($stmt->execute()) {
    $newId = $conn->insert_id;
    $data['id'] = $newId;
    sendResponse(['success' => true, 'profile' => $data, 'message' => 'Profile created']);
} else {
    sendResponse(['error' => 'Database error: ' . $stmt->error], 500);
}

$stmt->close();
$conn->close();
?>