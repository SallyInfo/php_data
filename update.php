<?php
header('Content-type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT');

try {
    require_once "../config/conn.php";


    if (
        empty($data['id']) ||
         empty($data['name']) ||
        empty($data['job']) ||
        empty($data['salary'])
    ) 
    {
        http_response_code(400);
        echo json_encode([
            'error' => true,
            'message' => 'All fields are required'
        ], JSON_PRETTY_PRINT);
        exit;
    }

    $id = (int)$data['id'];
    $name = trim($data['name']);
    $job = trim($data['job']);
    $salary = (float)$data['salary'];

    $sql = "UPDATE employees SET 
            $name = name,
            $job = job,
            $salary = salary
            WHERE $id = id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam('id:', $id);
    $stmt->bindParam('name:', $name);
    $stmt->bindParam('job:', $job);
    $stmt->bindParam('salary:', $salary);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode([
            'error' => true,
            'message' => 'Employee not found or no changes made'
        ], JSON_PRETTY_PRINT);
        exit;
    }

    http_response_code(200);
    echo json_encode([
        'error' => false,
        'message' => 'Employee updated successfully'
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Database error: ' . $e->getMessage()
    ], JSON_PRETTY_PRINT);

} 
catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Server error: ' . $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
