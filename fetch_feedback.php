<?php
include 'db.php'; // database connection

$type = $_GET['type'] ?? 'concern';
$type = ($type === 'concern' || $type === 'suggestion') ? $type : 'concern';


$stmt = $conn->prepare("SELECT id,name,email,phone,message,status,type FROM feedback_v2 WHERE type=?");
$stmt->bind_param("s",$type);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while($row = $result->fetch_assoc()){
    $row['status'] = strtolower($row['status']);
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);

$stmt->close();
$conn->close();
