<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include "../config.php";

// Read JSON input from frontend
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "No data received"]);
    exit;
}

$custId = isset($data['CUST_ID']) ? intval($data['CUST_ID']) : 0;
$roleOk = false;
if ($custId > 0) {
    $chk = $conn->prepare("SELECT ROLE FROM CUSTOMER WHERE CUST_ID = ? LIMIT 1");
    $chk->bind_param("i", $custId);
    $chk->execute();
    $res = $chk->get_result();
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $roleOk = (strtolower($row['ROLE']) === 'admin');
    }
    $chk->close();
}

if (!$roleOk) {
    echo json_encode(["success" => false, "message" => "Unauthorized: admin only"]);
    $conn->close();
    exit;
}

$title = $data['title'] ?? '';
$author = $data['author'] ?? '';
$price = $data['price'] ?? 0;
$description = $data['description'] ?? '';
$cover_url = $data['cover_url'] ?? '';

if (empty($title) || empty($author)) {
    echo json_encode(["success" => false, "message" => "Title and Author are required"]);
    exit;
}

// Detect optional COVER_URL column
$hasCover = false;
$colCheck = $conn->query("SHOW COLUMNS FROM BOOKS LIKE 'COVER_URL'");
if ($colCheck && $colCheck->num_rows > 0) {
    $hasCover = true;
}

if ($hasCover && !empty($cover_url)) {
    $stmt = $conn->prepare("INSERT INTO BOOKS (TITLE, AUTHOR, PRICE, DESCRIPTION, COVER_URL) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $title, $author, $price, $description, $cover_url);
} else {
    $stmt = $conn->prepare("INSERT INTO BOOKS (TITLE, AUTHOR, PRICE, DESCRIPTION) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $title, $author, $price, $description);
}

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Book added successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Error adding book", "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
