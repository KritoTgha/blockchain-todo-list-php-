<?php

require_once 'Block.php';

class Blockchain {
    private $chain;
    private $difficulty;
    private $pendingTasks;
    private $miningReward;

    public function __construct($difficulty = 2) {
        $this->chain = [$this->createGenesisBlock()];
        $this->difficulty = $difficulty;
        $this->pendingTasks = [];
        $this->miningReward = 100;
    }

    private function createGenesisBlock() {
        return new Block(0, time(), (object)[
            'id' => 0,
            'task' => 'Genesis Block - Simple Todo List Blockchain',
            'action' => 'genesis',
            'created_by' => 'system'
        ], '0');
    }

    public function getLatestBlock() {
        return $this->chain[count($this->chain) - 1];
    }

    public function addTask($taskData) {
        $this->pendingTasks[] = $taskData;
    }

    public function minePendingTasks($minerAddress) {
        // Create a new block with all pending tasks
        $block = new Block(
            count($this->chain),
            time(),
            $this->pendingTasks,
            $this->getLatestBlock()->getHash()
        );

        $block->mineBlock($this->difficulty);

        // Add the mined block to the chain
        $this->chain[] = $block;

        // Clear pending tasks
        $this->pendingTasks = [];

        return $block;
    }

    public function isChainValid() {
        for ($i = 1; $i < count($this->chain); $i++) {
            $currentBlock = $this->chain[$i];
            $previousBlock = $this->chain[$i - 1];

            // Check if current block's hash is valid
            if ($currentBlock->getHash() !== $currentBlock->calculateHash()) {
                return false;
            }

            // Check if previous block's hash matches
            if ($currentBlock->getPreviousHash() !== $previousBlock->getHash()) {
                return false;
            }
        }
        return true;
    }

    public function getChain() {
        return array_map(function($block) {
            return $block->toArray();
        }, $this->chain);
    }

    public function getChainLength() {
        return count($this->chain);
    }

    public function getPendingTasksCount() {
        return count($this->pendingTasks);
    }

    // Find task in blockchain
    public function findTask($taskId) {
        foreach ($this->chain as $block) {
            $taskData = $block->getTask();

            // Handle different task data structures
            if (is_array($taskData)) {
                // Check if this is an array of task objects
                foreach ($taskData as $task) {
                    if (is_array($task) && isset($task['id'])) {
                        if ($task['id'] == $taskId) {
                            return [
                                'block' => $block->toArray(),
                                'found' => true
                            ];
                        }
                    } elseif (is_object($task) && isset($task->id)) {
                        if ($task->id == $taskId) {
                            return [
                                'block' => $block->toArray(),
                                'found' => true
                            ];
                        }
                    }
                }
            } elseif (is_object($taskData) && isset($taskData->id)) {
                // Single task object
                if ($taskData->id == $taskId) {
                    return [
                        'block' => $block->toArray(),
                        'found' => true
                    ];
                }
            } elseif (is_array($taskData) && isset($taskData['id'])) {
                // Single task array
                if ($taskData['id'] == $taskId) {
                    return [
                        'block' => $block->toArray(),
                        'found' => true
                    ];
                }
            }
        }
        return ['found' => false];
    }

    // Get blockchain statistics
    public function getStats() {
        $totalTasks = 0;
        foreach ($this->chain as $block) {
            $tasks = is_array($block->getTask()) ? $block->getTask() : [$block->getTask()];
            $totalTasks += count($tasks);
        }

        return [
            'total_blocks' => count($this->chain),
            'total_tasks' => $totalTasks,
            'difficulty' => $this->difficulty,
            'pending_tasks' => count($this->pendingTasks),
            'is_valid' => $this->isChainValid(),
            'latest_hash' => $this->getLatestBlock()->getHash()
        ];
    }

    public function loadChain($chainData) {
        $this->chain = [];
        foreach ($chainData as $blockData) {
            $block = new Block(
                $blockData['index'],
                $blockData['timestamp'],
                $blockData['task'],
                $blockData['previousHash']
            );
            $block->setHash($blockData['hash']);
            $this->chain[] = $block;
        }
    }
}
