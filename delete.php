<?php
    header('Content-type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: DELETE');

try {
    require_once "../config/conn.php";

    if(!isset($_GET["id"]) || empty(trim($_GET["id"]))){
        http_response_code(400);
        echo json_encode([
            'error:' => true, 
            'message' => 'id number is required'
        ], JSON_PRETTY_PRINT);
        exit;
    }

    $id = (int)$_GET["id"];

    $tableName = 'employees';
    $sql = "DELETE FROM $tableName WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam('id', $id);
    $stmt->execute();

    if($stmt->rowCount() === 0){
        http_response_code(404);
        echo json_encode([
            'error' => true,
            'message' => "employee not found"
        ], JSON_PRETTY_PRINT);
        exit;
    }

    http_response_code(200);
    echo json_encode([
            'error' => false,
            'message' => "employee deleted successfully"
        ], JSON_PRETTY_PRINT);
}

catch (PDOException $e) {
     http_response_code(500);
     echo json_encode([
         'error' => true,
         'message' => 'Database error: ' . $e->getMessage()
     ], JSON_PRETTY_PRINT);
}

catch(Exception $e) {
    http_response_code(500);
     echo json_encode([
        'error'=> true,
        'message' => 'Server error: ' . $e->getMessage()
    ], JSON_PRETTY_PRINT);
}