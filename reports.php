<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
if (isset($_GET['export']) && $_GET['export']=='residents') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="residents.csv"');
    $out = fopen('php://output','w');
    fputcsv($out, ['ID','First EN','Last EN','First AM','Last AM','National ID','Phone','Household']);
    $res = $conn->query("SELECT r.*, h.address FROM residents r LEFT JOIN households h ON r.household_id = h.id");
    while($row = $res->fetch_assoc()) {
        fputcsv($out, [$row['id'],$row['first_name_en'],$row['last_name_en'],$row['first_name_am'],$row['last_name_am'],$row['national_id'],$row['phone'],$row['address']]);
    }
    fclose($out); exit;
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Reports</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container mt-4"><h3>Reports</h3><a class="btn btn-primary" href="reports.php?export=residents">Export Residents (CSV)</a></div>
</body></html>
