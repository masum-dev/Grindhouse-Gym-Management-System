<?php
header('Content-Type: application/json');
require_once('../includes/config.php');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $sql = "SELECT * FROM equipment WHERE id = ?";
            $stmt = mysqli_prepare($link, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $equipment = mysqli_fetch_assoc($result);
            echo json_encode($equipment);
        } else {
            $sql = "SELECT * FROM equipment";
            $result = mysqli_query($link, $sql);
            $equipment = mysqli_fetch_all($result, MYSQLI_ASSOC);
            echo json_encode($equipment);
        }
        break;
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "INSERT INTO equipment (name, status, warranty, purchase_date, cost) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "sssds", $data['name'], $data['status'], $data['warranty'], $data['purchase_date'], $data['cost']);
        mysqli_stmt_execute($stmt);
        echo json_encode(['id' => mysqli_insert_id($link)]);
        break;
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "UPDATE equipment SET name=?, status=?, warranty=?, purchase_date=?, cost=? WHERE id=?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "ssssdi", $data['name'], $data['status'], $data['warranty'], $data['purchase_date'], $data['cost'], $data['id']);
        mysqli_stmt_execute($stmt);
        echo json_encode(['success' => true]);
        break;
    case 'DELETE':
        $id = $_GET['id'];
        $sql = "DELETE FROM equipment WHERE id=?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        echo json_encode(['success' => true]);
        break;
}
mysqli_close($link);