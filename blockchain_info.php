<?php
include 'config.php';

try {
    // Get blockchain information
    $blockchainInfo = getBlockchainInfo();

    echo json_encode([
        'success' => true,
        'blockchain' => $blockchainInfo
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>