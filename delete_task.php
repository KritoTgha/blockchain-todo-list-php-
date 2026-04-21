<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    if (!empty($id)) {
        try {
            // Get task data before deletion for blockchain record
            $taskStmt = $pdo->prepare("SELECT task FROM tasks WHERE id = ?");
            $taskStmt->execute([$id]);
            $task = $taskStmt->fetchColumn();

            if ($task) {
                // Add deletion action to blockchain before deleting from database
                $blockchainResult = addToBlockchain($id, $task, 'delete');

                // Delete from database
                $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
                $stmt->execute([$id]);

                echo json_encode([
                    'success' => true,
                    'task_id' => $id,
                    'deleted_task' => $task,
                    'blockchain_verified' => $blockchainResult['success']
                ]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Task not found']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Task ID is required']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>
