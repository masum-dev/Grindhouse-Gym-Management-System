<?php
header('Content-Type: application/json');
require_once('../includes/config.php');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT * FROM plans";
        $result = mysqli_query($link, $sql);
        $plans = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($plans);
        break;
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "INSERT INTO plans (name, duration_months, price_bdt, description, status) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "sidss", $data['name'], $data['duration_months'], $data['price_bdt'], $data['description'], $data['status']);
        mysqli_stmt_execute($stmt);
        echo json_encode(['id' => mysqli_insert_id($link)]);
        break;
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "UPDATE plans SET name=?, duration_months=?, price_bdt=?, description=?, status=? WHERE id=?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "sidssi", $data['name'], $data['duration_months'], $data['price_bdt'], $data['description'], $data['status'], $data['id']);
        mysqli_stmt_execute($stmt);
        echo json_encode(['success' => true]);
        break;
    case 'DELETE':
        $id = $_GET['id'];
        $sql = "DELETE FROM plans WHERE id=?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        echo json_encode(['success' => true]);
        break;
}
mysqli_close($link);
?>