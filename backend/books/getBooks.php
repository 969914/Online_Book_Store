<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include "../config.php";

$hasEnabled = false;
$colCheck = $conn->query("SHOW COLUMNS FROM BOOKS LIKE 'ENABLED'");
if ($colCheck && $colCheck->num_rows > 0) {
    $hasEnabled = true;
}

$sql = $hasEnabled
    ? "SELECT * FROM BOOKS WHERE ENABLED = 1 ORDER BY CREATED_AT DESC"
    : "SELECT * FROM BOOKS ORDER BY CREATED_AT DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $books = [];
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
    echo json_encode(["success" => true, "data" => $books]);
} else {
    echo json_encode(["success" => false, "message" => "No books found"]);
}

$conn->close();
?>
