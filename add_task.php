<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $task = $_POST['task'];

    if (!empty($task)) {
        try {
            // Insert task into database
            $stmt = $pdo->prepare("INSERT INTO tasks (task) VALUES (?)");
            $stmt->execute([$task]);

            $taskId = $pdo->lastInsertId();

            // Add to blockchain
            $blockchainResult = addToBlockchain($taskId, $task, 'add');

            if ($blockchainResult['success']) {
                // Update task with blockchain info
                $updateStmt = $pdo->prepare("
                    UPDATE tasks
                    SET blockchain_verified = TRUE,
                        block_hash = ?,
                        block_index = ?
                    WHERE id = ?
                ");
                $updateStmt->execute([
                    $blockchainResult['block_hash'],
                    $blockchainResult['block_index'],
                    $taskId
                ]);

                echo json_encode([
                    'success' => true,
                    'task_id' => $taskId,
                    'blockchain_verified' => true,
                    'block_hash' => $blockchainResult['block_hash']
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'task_id' => $taskId,
                    'blockchain_verified' => false,
                    'message' => 'Task added but blockchain verification failed'
                ]);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Task cannot be empty']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>
