<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);
if (!$data || !isset($data['BOOK_ID']) || !isset($data['ENABLED'])) {
  echo json_encode(["success" => false, "message" => "BOOK_ID and ENABLED are required"]);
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

// Check if ENABLED column exists
$colCheck = $conn->query("SHOW COLUMNS FROM BOOKS LIKE 'ENABLED'");
if (!$colCheck || $colCheck->num_rows === 0) {
  echo json_encode(["success" => false, "message" => "ENABLED column not found in BOOKS table"]);
  $conn->close();
  exit;
}

$bookId = intval($data['BOOK_ID']);
$enabled = intval($data['ENABLED']) ? 1 : 0;

$stmt = $conn->prepare("UPDATE BOOKS SET ENABLED=? WHERE BOOK_ID=?");
$stmt->bind_param("ii", $enabled, $bookId);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Book updated"]);
} else {
  echo json_encode(["success" => false, "message" => "Update failed", "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
