<?php
include 'config.php';

try {
    $stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($tasks) > 0) {
        foreach ($tasks as $row) {
            $blockchainStatus = '';
            $verificationClass = '';

            if ($row['blockchain_verified']) {
                $blockchainStatus = ' <span class="blockchain-verified" title="Verified on Blockchain">✓ BC</span>';
                $verificationClass = ' blockchain-task';
            }

            echo '<li class="' . $verificationClass . '" data-id="' . $row['id'] . '">' .
                 htmlspecialchars($row['task']) .
                 $blockchainStatus .
                 ' <div class="task-actions">' .
                 ' <button class="editTask" data-id="' . $row['id'] . '">Edit</button>' .
                 ' <button class="deleteTask" data-id="' . $row['id'] . '">Delete</button>' .
                 ' <button class="verifyTask" data-id="' . $row['id'] . '">Verify</button>' .
                 ' </div>' .
                 '</li>';
        }
    } else {
        echo '<li>No tasks found.</li>';
    }
} catch (PDOException $e) {
    echo '<li>Error loading tasks: ' . htmlspecialchars($e->getMessage()) . '</li>';
}
?>
