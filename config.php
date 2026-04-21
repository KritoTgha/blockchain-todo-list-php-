<?php

// Database configuration
$host = 'localhost';
$dbname = 'todolist';
$user = 'root'; // Change if necessary
$pass = ''; // Change if necessary

// Create a new PDO instance
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}

// Blockchain configuration
define('BLOCKCHAIN_ENABLED', true);
define('BLOCKCHAIN_DIFFICULTY', 2); // Lower difficulty for faster mining
define('BLOCKCHAIN_STORAGE_FILE', __DIR__ . '/blockchain_data.json');

// Load blockchain classes
require_once __DIR__ . '/blockchain/Blockchain.php';
require_once __DIR__ . '/blockchain/BlockchainStorage.php';

// Initialize blockchain storage
$blockchainStorage = new BlockchainStorage($pdo, BLOCKCHAIN_STORAGE_FILE);

// Helper function to add task to blockchain
function addToBlockchain($taskId, $task, $action = 'add') {
    global $blockchainStorage;
    if (BLOCKCHAIN_ENABLED) {
        try {
            $result = $blockchainStorage->addTaskToBlockchain($taskId, $task, $action);
            return $result;
        } catch (Exception $e) {
            error_log("Blockchain error: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    return ['success' => false, 'message' => 'Blockchain disabled'];
}

// Helper function to get blockchain info
function getBlockchainInfo() {
    global $blockchainStorage;
    return $blockchainStorage->getBlockchainInfo();
}

// Helper function to verify task on blockchain
function verifyTaskOnBlockchain($taskId) {
    global $blockchainStorage;
    return $blockchainStorage->getTaskBlockInfo($taskId);
}
?>
