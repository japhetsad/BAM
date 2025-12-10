<?php
$dsn  = 'odbc:DSN=MySQL_ODBC';
$user = 'root';
$pass = '';

try {
    $conn = new PDO($dsn, $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("ODBC Connection failed: " . $e->getMessage());
}
?>
