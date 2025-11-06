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

$sql = "SELECT p.PURCHASE_ID, p.PURCHASE_DATE, b.BOOK_ID, b.TITLE, b.AUTHOR, b.PRICE, b.DESCRIPTION
        FROM PURCHASES p
        JOIN BOOKS b ON p.BOOK_ID = b.BOOK_ID
        WHERE p.CUST_ID = ?
        ORDER BY p.PURCHASE_DATE DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cust_id);
$stmt->execute();
$result = $stmt->get_result();

$purchases = [];
while ($row = $result->fetch_assoc()) {
    $purchases[] = $row;
}

echo json_encode(["success" => true, "data" => $purchases]);

$stmt->close();
$conn->close();
?>
