<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include 'config.php';

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data || empty($data['name']) || empty($data['email']) || empty($data['password'])) {
    echo json_encode(["success" => false, "message" => "All fields are required"]);
    exit;
}

$name = trim($data['name']);
$email = trim($data['email']);
$password = password_hash(trim($data['password']), PASSWORD_DEFAULT);
$role = isset($data['role']) ? $data['role'] : 'user';

// Check if user already exists
$check = $conn->prepare("SELECT EMAIL FROM CUSTOMER WHERE EMAIL = ?");
$check->bind_param("s", $email);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Email already registered"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO CUSTOMER (NAME, EMAIL, PASSWORD, ROLE) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $password, $role);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Registration successful"]);
} else {
    echo json_encode(["success" => false, "message" => "Database error"]);
}

$stmt->close();
$conn->close();
?>
