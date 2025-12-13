<?php
require 'db.php';

$stmt = $conn->query("
    SELECT id,name,email,age,membership_type,start_date,notes,created_at
    FROM gym_members
    ORDER BY id DESC
");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=gym_members_export.csv');

$out = fopen('php://output','w');

if($rows){
    fputcsv($out, array_keys($rows[0]));
    foreach($rows as $row){
        fputcsv($out, $row);
    }
}
fclose($out);
exit;
    