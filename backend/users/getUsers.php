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

$sql = "SELECT CUST_ID as id, NAME as name, EMAIL as email, ROLE as role FROM CUSTOMER ORDER BY CUST_ID DESC";
$result = $conn->query($sql);
$users = [];
while ($result && ($row = $result->fetch_assoc())) {
  $users[] = $row;
}

echo json_encode(["success" => true, "data" => $users]);
$conn->close();
?>
