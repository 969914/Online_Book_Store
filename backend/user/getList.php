<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data['CUST_ID'])) {
    echo json_encode(["success" => false, "message" => "CUST_ID is required"]);
    exit;
}

$cust_id = intval($data['CUST_ID']);

// Select list with book details
$sql = "SELECT u.LIST_ID, b.BOOK_ID, b.TITLE, b.AUTHOR, b.PRICE, b.DESCRIPTION, u.ADDED_AT
        FROM USER_READING_LIST u
        JOIN BOOKS b ON u.BOOK_ID = b.BOOK_ID
        WHERE u.CUST_ID = ?
        ORDER BY u.ADDED_AT DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cust_id);
$stmt->execute();
$result = $stmt->get_result();

$list = [];
while ($row = $result->fetch_assoc()) {
    $list[] = $row;
}

echo json_encode(["success" => true, "data" => $list]);

$stmt->close();
$conn->close();
?>
