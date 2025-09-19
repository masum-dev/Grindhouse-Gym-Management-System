<?php
header('Content-Type: application/json');
require_once('../includes/config.php');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT * FROM trainers";
        $result = mysqli_query($link, $sql);
        $trainers = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($trainers);
        break;
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "INSERT INTO trainers (name, contact, specialization, experience, salary, certifications) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "sssids", $data['name'], $data['contact'], $data['specialization'], $data['experience'], $data['salary'], $data['certifications']);
        mysqli_stmt_execute($stmt);
        echo json_encode(['id' => mysqli_insert_id($link)]);
        break;
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "UPDATE trainers SET name=?, contact=?, specialization=?, experience=?, salary=?, certifications=? WHERE id=?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "sssidss", $data['name'], $data['contact'], $data['specialization'], $data['experience'], $data['salary'], $data['certifications'], $data['id']);
        mysqli_stmt_execute($stmt);
        echo json_encode(['success' => true]);
        break;
    case 'DELETE':
        $id = $_GET['id'];
        $sql = "DELETE FROM trainers WHERE id=?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        echo json_encode(['success' => true]);
        break;
}
mysqli_close($link);
?>