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

$stmt = $conn->prepare("DELETE FROM USER_READING_LIST WHERE CUST_ID = ? AND BOOK_ID = ?");
$stmt->bind_param("ii", $cust_id, $book_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["success" => true, "message" => "Book removed from your list"]);
    } else {
        echo json_encode(["success" => false, "message" => "Book not found in your list"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Failed to remove", "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
