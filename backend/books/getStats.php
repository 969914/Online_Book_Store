<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);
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

// Aggregate wishlist and purchase counts per book
$statsSql = "SELECT b.BOOK_ID,
    SUM(CASE WHEN r.BOOK_ID IS NOT NULL THEN 1 ELSE 0 END) AS wishlist_count,
    SUM(CASE WHEN p.BOOK_ID IS NOT NULL THEN 1 ELSE 0 END) AS purchase_count
  FROM BOOKS b
  LEFT JOIN USER_READING_LIST r ON b.BOOK_ID = r.BOOK_ID
  LEFT JOIN PURCHASES p ON b.BOOK_ID = p.BOOK_ID
  GROUP BY b.BOOK_ID";

$result = $conn->query($statsSql);
$stats = [];
if ($result) {
  while ($row = $result->fetch_assoc()) {
    $stats[] = $row;
  }
}

echo json_encode(["success" => true, "data" => $stats]);
$conn->close();
?>
