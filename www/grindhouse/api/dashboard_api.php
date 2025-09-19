<?php
header('Content-Type: application/json');
require_once('../includes/config.php');

$counts = array(
    'members' => 0,
    'trainers' => 0,
    'equipment' => 0,
    'plans' => 0,
    'activeMembers' => 0,
    'maintenanceEquipment' => 0,
    'totalRevenue' => 0
);

// Count all members
$result = mysqli_query($link, "SELECT COUNT(*) AS count FROM members");
$row = mysqli_fetch_assoc($result);
$counts['members'] = $row['count'];

// Count all trainers
$result = mysqli_query($link, "SELECT COUNT(*) AS count FROM trainers");
$row = mysqli_fetch_assoc($result);
$counts['trainers'] = $row['count'];

// Count all equipment
$result = mysqli_query($link, "SELECT COUNT(*) AS count FROM equipment");
$row = mysqli_fetch_assoc($result);
$counts['equipment'] = $row['count'];

// Count all plans
$result = mysqli_query($link, "SELECT COUNT(*) AS count FROM plans");
$row = mysqli_fetch_assoc($result);
$counts['plans'] = $row['count'];

// Count active members
$result = mysqli_query($link, "SELECT COUNT(*) AS count FROM members WHERE status = 'Active'");
$row = mysqli_fetch_assoc($result);
$counts['activeMembers'] = $row['count'];

// Count equipment on maintenance
$result = mysqli_query($link, "SELECT COUNT(*) AS count FROM equipment WHERE status = 'Maintenance'");
$row = mysqli_fetch_assoc($result);
$counts['maintenanceEquipment'] = $row['count'];

// Calculate total revenue from active plans
$result = mysqli_query($link, "SELECT SUM(price_bdt) AS total FROM plans WHERE status = 'Active'");
$row = mysqli_fetch_assoc($result);
$counts['totalRevenue'] = number_format($row['total'], 2);

mysqli_close($link);
echo json_encode($counts);
?>