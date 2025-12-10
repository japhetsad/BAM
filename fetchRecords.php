<?php
header('Content-Type: application/json');
require 'db.php';

$stmt = $conn->query("
    SELECT id,name,age,email,membership_type,start_date,created_at
    FROM gym_members
    ORDER BY id DESC
");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
