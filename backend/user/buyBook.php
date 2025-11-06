<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data['CUST_ID']) || empty($data['BOOK_ID'])) {
    echo json_encode(["success" => false, "message" => "CUST_ID and BOOK_ID are required"]);
    exit;
}

$cust_id = intval($data['CUST_ID']);
$book_id = intval($data['BOOK_ID']);

// Check book exists and enabled if column exists
$enabledOk = true;
$checkCol = $conn->query("SHOW COLUMNS FROM BOOKS LIKE 'ENABLED'");
$hasEnabled = $checkCol && $checkCol->num_rows > 0;
$check = $conn->prepare($hasEnabled
  ? "SELECT BOOK_ID, COALESCE(ENABLED,1) AS ENABLED FROM BOOKS WHERE BOOK_ID = ?"
  : "SELECT BOOK_ID FROM BOOKS WHERE BOOK_ID = ?");
$check->bind_param("i", $book_id);
$check->execute();
$res = $check->get_result();
if (!$res || $res->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Book not found"]);
    $check->close();
    $conn->close();
    exit;
}
if ($hasEnabled) {
    $row = $res->fetch_assoc();
    $enabledOk = intval($row['ENABLED']) === 1;
}
$check->close();

if (!$enabledOk) {
    echo json_encode(["success" => false, "message" => "Book is disabled"]);
    $conn->close();
    exit;
}

// Insert into PURCHASES
$stmt = $conn->prepare("INSERT INTO PURCHASES (CUST_ID, BOOK_ID, PURCHASE_DATE) VALUES (?, ?, NOW())");
$stmt->bind_param("ii", $cust_id, $book_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Purchase successful"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to purchase", "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
