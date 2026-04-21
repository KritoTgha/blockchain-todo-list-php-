<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $task = isset($_POST['task']) ? $_POST['task'] : '';

    if (!empty($id)) {
        try {
            // Get current task data for blockchain record
            $currentTaskStmt = $pdo->prepare("SELECT task FROM tasks WHERE id = ?");
            $currentTaskStmt->execute([$id]);
            $currentTask = $currentTaskStmt->fetchColumn();

            // Update task in database
            $stmt = $pdo->prepare("UPDATE tasks SET task = ? WHERE id = ?");
            $stmt->execute([$task, $id]);

            // Add edit action to blockchain
            $blockchainResult = addToBlockchain($id, $task, 'edit');

            echo json_encode([
                'success' => true,
                'task_id' => $id,
                'old_task' => $currentTask,
                'new_task' => $task,
                'blockchain_verified' => $blockchainResult['success']
            ]);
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
