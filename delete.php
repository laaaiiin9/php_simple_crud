<?php
include 'components/pdo.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['userid'])) {
        echo json_encode([
            'status' => 'error',
            'message' => 'UserID must be specified'
        ]);
        exit;
    } else {
        $uId = $_POST['userid'];

        try {

            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $pdo->prepare($sql);

            //$id = 3; // change this to the id you want to delete

            $stmt->execute([$uId]);

            echo json_encode([
                'status' => 'success',
                'message' => "UserID: {$uId} has been deleted.",
                'id' => $uId
            ]);
            exit;
        } catch (PDOException $error) {
            echo json_encode([
                'status' => 'error',
                'message' => "Error on deleting: {$error->getMessage()}"
            ]);
            exit;
            //echo 'Error on deleting: ' . $error->getMessage();
        }
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
    exit;
}
