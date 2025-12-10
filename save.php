<?php
header('Content-Type: application/json');
require 'db.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['success'=>false,'error'=>'Invalid request']);
    exit;
}

$name  = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$age   = $_POST['age'] ?? '';
$membership_type = $_POST['membership_type'] ?? '';
$start_date = $_POST['start_date'] ?? '';
$notes = $_POST['notes'] ?? '';

if(!$name || !$email){
    echo json_encode(['success'=>false,'error'=>'Name and Email required']);
    exit;
}

// 1) Save to database
$stmt = $conn->prepare("
    INSERT INTO gym_members (name,email,age,membership_type,start_date,notes,created_at)
    VALUES (?,?,?,?,?,?,NOW())
");
$stmt->execute([$name,$email,$age,$membership_type,$start_date,$notes]);

$id = $conn->lastInsertId();

// 2) Write to CSV
$csv = "C:\\xampp\\htdocs\\simpleform\\records.csv";
$new = !file_exists($csv);

$fp = fopen($csv, 'a');
if($fp){
    if(flock($fp, LOCK_EX)){
        if($new){
            fputcsv($fp, ['id','name','email','age','membership_type','start_date','notes','created_at']);
        }
        fputcsv($fp, [$id,$name,$email,$age,$membership_type,$start_date,$notes,date('Y-m-d H:i:s')]);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
}

echo json_encode(['success'=>true]);
exit;
