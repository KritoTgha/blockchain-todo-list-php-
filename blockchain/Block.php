<?php

class Block {
    private $index;
    private $timestamp;
    private $task;
    private $previousHash;
    private $hash;
    private $nonce;

    public function __construct($index, $timestamp, $task, $previousHash = '') {
        $this->index = $index;
        $this->timestamp = $timestamp;
        $this->task = $task;
        $this->previousHash = $previousHash;
        $this->nonce = 0;
        $this->hash = $this->calculateHash();
    }

    public function calculateHash() {
        return hash('sha256',
            $this->index .
            $this->previousHash .
            $this->timestamp .
            json_encode($this->task) .
            $this->nonce
        );
    }

    public function mineBlock($difficulty) {
        $target = str_repeat('0', $difficulty);
        while (substr($this->hash, 0, $difficulty) !== $target) {
            $this->nonce++;
            $this->hash = $this->calculateHash();
        }
    }

    // Getters
    public function getIndex() { return $this->index; }
    public function getTimestamp() { return $this->timestamp; }
    public function getTask() { return $this->task; }
    public function getPreviousHash() { return $this->previousHash; }
    public function getHash() { return $this->hash; }
    public function getNonce() { return $this->nonce; }

    // Setters
    public function setHash($hash) { $this->hash = $hash; }

    public function toArray() {
        return [
            'index' => $this->index,
            'timestamp' => $this->timestamp,
            'task' => $this->task,
            'previousHash' => $this->previousHash,
            'hash' => $this->hash,
            'nonce' => $this->nonce
        ];
    }
}
