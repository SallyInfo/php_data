<?php
header('Content-type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

try {
    require_once "../config/conn.php";

    if (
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

    $name = trim($data['name']);
    $job = trim($data['job']);
    $salary = (float)$data['salary'];

    $sql = "INSERT INTO employees (name:, job:, salary:)
             VALUES ($name, $job, $salary)";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam('name:', $name);
    $stmt->bindParam('job:', $job);
    $stmt->bindParam('salary:', $salary);
    $stmt->execute();

    http_response_code(201);
    echo json_encode([
        'error' => false,
        'message' => 'Employee added successfully',
        'id' => $pdo->lastInsertId()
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
