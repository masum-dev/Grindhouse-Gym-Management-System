<?php
header('Content-Type: application/json');
require_once('../includes/config.php');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT m.*, p.name AS plan_name FROM members m LEFT JOIN plans p ON m.plan_id = p.id";
        $result = mysqli_query($link, $sql);
        $members = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($members);
        break;
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "INSERT INTO members (name, email, phone, dob, gender, plan_id, address) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "sssssis", $data['name'], $data['email'], $data['phone'], $data['dob'], $data['gender'], $data['plan_id'], $data['address']);
        mysqli_stmt_execute($stmt);
        echo json_encode(['id' => mysqli_insert_id($link)]);
        break;
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "UPDATE members SET name=?, email=?, phone=?, dob=?, gender=?, plan_id=?, address=? WHERE id=?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "sssssisi", $data['name'], $data['email'], $data['phone'], $data['dob'], $data['gender'], $data['plan_id'], $data['address'], $data['id']);
        mysqli_stmt_execute($stmt);
        echo json_encode(['success' => true]);
        break;
    case 'DELETE':
        $id = $_GET['id'];
        $sql = "DELETE FROM members WHERE id=?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        echo json_encode(['success' => true]);
        break;
}
mysqli_close($link);
?>