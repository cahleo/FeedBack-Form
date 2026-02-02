<?php
include 'db.php'; // your database connection

$submitted = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';
    $type = $_POST['type'] ?? '';

    if($name && $email && $phone && $message && ($type=='concern'||$type=='suggestion')){
        $status = 'Pending';
        $stmt = $conn->prepare("INSERT INTO feedback_v2 (name,email,phone,message,status,type) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss",$name,$email,$phone,$message,$status,$type);

        if($stmt->execute()){
            $submitted = true;
        } else {
            $error = "Database error: ".$conn->error;
        }

        $stmt->close();
        $conn->close();
    } else {
        $error = "All fields are required and type must be valid.";
    }

    header('Content-Type: application/json');
    echo json_encode([
        'success'=>$submitted,
        'message'=>$submitted?'Feedback submitted successfully':$error
    ]);
    exit();
}
