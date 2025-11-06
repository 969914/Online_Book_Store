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

// ✅ Check if book exists
$checkBook = $conn->prepare("SELECT BOOK_ID FROM BOOKS WHERE BOOK_ID = ?");
$checkBook->bind_param("i", $book_id);
$checkBook->execute();
$rb = $checkBook->get_result();
if ($rb->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Book not found"]);
    $checkBook->close();
    $conn->close();
    exit;
}
$checkBook->close();

// ✅ Check duplicate
$check = $conn->prepare("SELECT LIST_ID FROM USER_READING_LIST WHERE CUST_ID = ? AND BOOK_ID = ?");
$check->bind_param("ii", $cust_id, $book_id);
$check->execute();
$res = $check->get_result();
if ($res && $res->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Book already in your list"]);
    $check->close();
    $conn->close();
    exit;
}
$check->close();

// ✅ Insert new record
$stmt = $conn->prepare("INSERT INTO USER_READING_LIST (CUST_ID, BOOK_ID) VALUES (?, ?)");
$stmt->bind_param("ii", $cust_id, $book_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Book added to your reading list"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to add to list", "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
