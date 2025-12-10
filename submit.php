<?php
require 'db.php'; // PDO ODBC connection from db.php

// FORM DATA
$fname = $_POST['fname'] ?? '';
$lname = $_POST['lname'] ?? '';
$address = $_POST['address'] ?? '';
$email = $_POST['email'] ?? '';
$emergency = $_POST['emergency'] ?? '';
$membership = $_POST['membership'] ?? '';

$priceList = [
    "daily" => 79,
    "weekly" => 299,
    "monthly_basic" => 999,
    "quarterly" => 1999,
    "annual_premium" => 3999
];

$price = $priceList[$membership] ?? 0;

if (!$fname || !$lname || !$email) {
    die("First Name, Last Name, and Email are required.");
}

try {
    // ----- INSERT TO DATABASE USING PDO-ODBC -----
    $stmt = $conn->prepare("
    INSERT INTO gym_members
    (fname, lname, address, email, emergency, membership_type, price, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
");
$stmt->execute([$fname, $lname, $address, $email, $emergency, $membership, $price]);

    // ----- APPEND RECORD TO CSV FILE -----
    $csv_path = "C:/xampp/htdocs/simpleform/records.csv";
    $newFile = !file_exists($csv_path);
    $fp = fopen($csv_path, 'a');
    if ($fp) {
        if (flock($fp, LOCK_EX)) {
            if ($newFile) {
                fputcsv($fp, ['fname','lname','address','email','emergency','membership','price','created_at']);
            }
            fputcsv($fp, [$fname, $lname, $address, $email, $emergency, $membership, $price, date("Y-m-d H:i:s")]);
            flock($fp, LOCK_UN);
        }
        fclose($fp);
    }

    echo "Membership submitted successfully!";
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
