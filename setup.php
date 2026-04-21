<?php
/**
 * Blockchain Todo List - Setup Wizard
 * Run this file to configure your blockchain todo list application
 */

// Configuration form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Blockchain Todo List - Setup</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
            .setup-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
            h1 { color: #667eea; text-align: center; }
            .form-group { margin-bottom: 20px; }
            label { display: block; margin-bottom: 5px; font-weight: bold; }
            input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
            button { background: #667eea; color: white; padding: 15px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; width: 100%; }
            button:hover { background: #764ba2; }
            .info { background: #e3f2fd; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        </style>
    </head>
    <body>
        <div class="setup-container">
            <h1>🔗 Blockchain Todo List Setup</h1>

            <div class="info">
                <strong>👋 Welcome!</strong> This setup wizard will configure your blockchain todo list application.
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>Database Host:</label>
                    <input type="text" name="host" value="localhost" required>
                </div>

                <div class="form-group">
                    <label>Database Name:</label>
                    <input type="text" name="dbname" value="todolist" required>
                </div>

                <div class="form-group">
                    <label>Database Username:</label>
                    <input type="text" name="user" value="root" required>
                </div>

                <div class="form-group">
                    <label>Database Password:</label>
                    <input type="password" name="pass" value="">
                </div>

                <div class="form-group">
                    <label>Blockchain Difficulty (1-4):</label>
                    <input type="number" name="difficulty" value="2" min="1" max="4">
                    <small>Lower = faster, Higher = more secure</small>
                </div>

                <button type="submit">Start Setup →</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Process setup
$host = $_POST['host'];
$dbname = $_POST['dbname'];
$user = $_POST['user'];
$pass = $_POST['pass'];
$difficulty = $_POST['difficulty'];

$errors = [];

// Test database connection
try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    $pdo->exec("USE `$dbname`");

    // Create tables
    $sql = "
        CREATE TABLE IF NOT EXISTS tasks (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            task VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            blockchain_verified BOOLEAN DEFAULT FALSE,
            block_hash VARCHAR(255) NULL,
            block_index INT NULL
        );

        CREATE TABLE IF NOT EXISTS blockchain_transactions (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            task_id INT(11) NOT NULL,
            block_hash VARCHAR(255) NOT NULL,
            action VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS blockchain_stats (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            stat_key VARCHAR(100) NOT NULL UNIQUE,
            stat_value TEXT NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        );
    ";

    $pdo->exec($sql);

    // Update config file
    $configContent = "<?php

// Database configuration
\$host = '$host';
\$dbname = '$dbname';
\$user = '$user';
\$pass = '$pass';

// Create a new PDO instance
try {
    \$pdo = new PDO(\"mysql:host=\$host;dbname=\$dbname\", \$user, \$pass);
    \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException \$e) {
    echo 'Connection failed: ' . \$e->getMessage();
}

// Blockchain configuration
define('BLOCKCHAIN_ENABLED', true);
define('BLOCKCHAIN_DIFFICULTY', $difficulty);
define('BLOCKCHAIN_STORAGE_FILE', __DIR__ . '/blockchain_data.json');

// Load blockchain classes
require_once __DIR__ . '/blockchain/Blockchain.php';
require_once __DIR__ . '/blockchain/BlockchainStorage.php';

// Initialize blockchain storage
\$blockchainStorage = new BlockchainStorage(\$pdo, BLOCKCHAIN_STORAGE_FILE);

// Helper function to add task to blockchain
function addToBlockchain(\$taskId, \$task, \$action = 'add') {
    global \$blockchainStorage;
    if (BLOCKCHAIN_ENABLED) {
        try {
            \$result = \$blockchainStorage->addTaskToBlockchain(\$taskId, \$task, \$action);
            return \$result;
        } catch (Exception \$e) {
            error_log(\"Blockchain error: \" . \$e->getMessage());
            return ['success' => false, 'error' => \$e->getMessage()];
        }
    }
    return ['success' => false, 'message' => 'Blockchain disabled'];
}

// Helper function to get blockchain info
function getBlockchainInfo() {
    global \$blockchainStorage;
    return \$blockchainStorage->getBlockchainInfo();
}

// Helper function to verify task on blockchain
function verifyTaskOnBlockchain(\$taskId) {
    global \$blockchainStorage;
    return \$blockchainStorage->getTaskBlockInfo(\$taskId);
}
?>";

    file_put_contents('config.php', $configContent);

    // Initialize blockchain
    require_once 'blockchain/Blockchain.php';
    require_once 'blockchain/BlockchainStorage.php';
    $blockchainStorage = new BlockchainStorage($pdo);

    // Test blockchain
    $blockchainInfo = $blockchainStorage->getBlockchainInfo();

} catch (Exception $e) {
    $errors[] = $e->getMessage();
}

// Display results
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Setup Complete</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .success { background: #d4edda; color: #155724; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .error { background: #f8d7da; color: #721c24; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .info { background: #d1ecf1; color: #0c5460; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 15px 30px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px; }
        .btn:hover { background: #218838; }
    </style>
</head>
<body>
    <?php if (empty($errors)): ?>
        <div class="success">
            <h2>✅ Setup Complete!</h2>
            <p>Your blockchain todo list is ready to use.</p>
        </div>

        <div class="info">
            <h3>📊 Blockchain Statistics:</h3>
            <ul>
                <li>Total Blocks: <?php echo $blockchainInfo['total_blocks']; ?></li>
                <li>Chain Valid: <?php echo $blockchainInfo['is_valid'] ? '✓ Yes' : '✗ No'; ?></li>
                <li>Difficulty Level: <?php echo $difficulty; ?></li>
            </ul>
        </div>

        <a href="index.php" class="btn">🚀 Launch Application</a>
        <a href="blockchain_explorer.php" class="btn">🔗 Blockchain Explorer</a>

    <?php else: ?>
        <div class="error">
            <h2>❌ Setup Failed</h2>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <a href="setup.php" class="btn">🔄 Try Again</a>
    <?php endif; ?>
</body>
</html>