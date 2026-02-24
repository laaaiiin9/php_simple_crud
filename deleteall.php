<?php

include 'components/pdo.php';

$request_method = $_SERVER['REQUEST_METHOD'];

if ($request_method === 'POST') {

    try {
        $pdo->query("TRUNCATE TABLE users");

        echo json_encode([
            'status' => 'success',
            'message' => 'All data has been deleted successfully!'
        ]);
        exit;
    } catch (PDOException $err) {
        echo json_encode([
            'status' => 'error',
            'message' => $err->getMessage()
        ]);
        exit;
    }
}
