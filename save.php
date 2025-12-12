<?php
require 'db.php'; // PDO ODBC connection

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
    $stmt = $conn->prepare("
        INSERT INTO gym_members
        (fname, lname, address, email, emergency, membership_type, price, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$fname, $lname, $address, $email, $emergency, $membership, $price]);

    echo "Membership submitted successfully!";
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
