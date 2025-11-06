<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['BOOK_ID'])) {
    echo json_encode(["success" => false, "message" => "Invalid request — BOOK_ID missing"]);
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
$book_id = intval($data['BOOK_ID']);
$cover_url = $data['cover_url'] ?? '';

// Update statement with optional COVER_URL if column exists and value provided
$hasCover = false;
$colCheck = $conn->query("SHOW COLUMNS FROM BOOKS LIKE 'COVER_URL'");
if ($colCheck && $colCheck->num_rows > 0) { $hasCover = true; }

if ($hasCover && $cover_url !== '') {
    $stmt = $conn->prepare("UPDATE BOOKS SET TITLE=?, AUTHOR=?, PRICE=?, DESCRIPTION=?, COVER_URL=? WHERE BOOK_ID=?");
    $stmt->bind_param("ssdssi", $title, $author, $price, $description, $cover_url, $book_id);
} else {
    $stmt = $conn->prepare("UPDATE BOOKS SET TITLE=?, AUTHOR=?, PRICE=?, DESCRIPTION=? WHERE BOOK_ID=?");
    $stmt->bind_param("ssdsi", $title, $author, $price, $description, $book_id);
}

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Book updated successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Update failed", "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
