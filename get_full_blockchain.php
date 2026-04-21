<?php
include 'config.php';

try {
    // Get full blockchain data
    $blockchainStorage = new BlockchainStorage($pdo);
    $fullChain = $blockchainStorage->getFullChain();

    echo json_encode([
        'success' => true,
        'chain' => $fullChain,
        'total_blocks' => count($fullChain)
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>