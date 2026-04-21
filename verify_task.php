<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $taskId = isset($_GET['task_id']) ? $_GET['task_id'] : 0;

    if (!empty($taskId)) {
        try {
            // Verify task on blockchain
            $blockchainInfo = verifyTaskOnBlockchain($taskId);

            if ($blockchainInfo['found']) {
                echo json_encode([
                    'success' => true,
                    'verified' => true,
                    'blockchain_info' => $blockchainInfo
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'verified' => false,
                    'message' => 'Task not found on blockchain'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Task ID is required']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>