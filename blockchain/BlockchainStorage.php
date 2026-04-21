<?php

require_once 'Blockchain.php';

class BlockchainStorage {
    private $db;
    private $blockchain;
    private $storageFile;

    public function __construct($database, $storageFile = 'blockchain_data.json') {
        $this->db = $database;
        $this->storageFile = $storageFile;
        $this->blockchain = $this->loadBlockchain();
    }

    private function loadBlockchain() {
        if (file_exists($this->storageFile)) {
            $data = json_decode(file_get_contents($this->storageFile), true);
            $blockchain = new Blockchain();
            if (isset($data['chain'])) {
                $blockchain->loadChain($data['chain']);
            }
            return $blockchain;
        }
        return new Blockchain();
    }

    private function saveBlockchain() {
        $data = [
            'chain' => $this->blockchain->getChain(),
            'last_updated' => time()
        ];
        file_put_contents($this->storageFile, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function addTaskToBlockchain($taskId, $task, $action = 'add', $createdBy = 'user') {
        $taskData = (object)[
            'id' => $taskId,
            'task' => $task,
            'action' => $action,
            'created_by' => $createdBy,
            'timestamp' => time()
        ];

        $this->blockchain->addTask($taskData);

        // Mine the block immediately for simplicity
        $block = $this->blockchain->minePendingTasks('user');

        // Save to file
        $this->saveBlockchain();

        // Log to database
        $this->logToDatabase($taskId, $block->getHash(), $action);

        return [
            'success' => true,
            'block_hash' => $block->getHash(),
            'block_index' => $block->getIndex()
        ];
    }

    private function logToDatabase($taskId, $blockHash, $action) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO blockchain_transactions (task_id, block_hash, action, created_at)
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([$taskId, $blockHash, $action]);
        } catch (PDOException $e) {
            // Table might not exist yet, ignore for now
            error_log("Blockchain log error: " . $e->getMessage());
        }
    }

    public function getTaskBlockInfo($taskId) {
        $result = $this->blockchain->findTask($taskId);

        if ($result['found']) {
            $block = $result['block'];
            return [
                'found' => true,
                'block_index' => $block['index'],
                'block_hash' => $block['hash'],
                'timestamp' => date('Y-m-d H:i:s', $block['timestamp']),
                'verified' => true
            ];
        }

        return ['found' => false];
    }

    public function getBlockchainInfo() {
        return $this->blockchain->getStats();
    }

    public function getFullChain() {
        return $this->blockchain->getChain();
    }

    public function verifyChain() {
        return $this->blockchain->isChainValid();
    }

    public function getBlockchain() {
        return $this->blockchain;
    }
}
