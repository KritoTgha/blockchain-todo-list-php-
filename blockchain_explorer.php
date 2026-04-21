<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blockchain Explorer - Todo List</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .explorer-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .explorer-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .explorer-content {
            padding: 20px;
        }

        .block-card {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }

        .block-card:hover {
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
        }

        .block-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }

        .block-number {
            font-size: 1.5em;
            font-weight: 700;
            color: #667eea;
        }

        .block-timestamp {
            color: #6c757d;
            font-size: 0.9em;
        }

        .block-hash {
            background: white;
            padding: 10px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 0.85em;
            word-break: break-all;
            margin-bottom: 10px;
            border-left: 4px solid #28a745;
        }

        .task-data {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
        }

        .task-item {
            padding: 10px;
            border-bottom: 1px solid #e9ecef;
        }

        .task-item:last-child {
            border-bottom: none;
        }

        .back-button {
            display: inline-block;
            margin: 20px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
        }

        .back-button:hover {
            background: #764ba2;
        }
    </style>
</head>
<body>
    <a href="index.php" class="back-button">← Back to Todo List</a>

    <div class="explorer-container">
        <div class="explorer-header">
            <h1>🔗 Blockchain Explorer</h1>
            <p>View all blocks and transactions on the todo list blockchain</p>
        </div>

        <div class="explorer-content">
            <div id="blocks-container">
                <p>Loading blockchain data...</p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            loadBlockchainExplorer();

            function loadBlockchainExplorer() {
                $.ajax({
                    url: 'blockchain_info.php',
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            displayBlockchain(response.blockchain);
                        } else {
                            $('#blocks-container').html('<p>Error loading blockchain: ' + response.error + '</p>');
                        }
                    },
                    error: function() {
                        $('#blocks-container').html('<p>Error loading blockchain data</p>');
                    }
                });
            }

            function displayBlockchain(blockchain) {
                $.ajax({
                    url: 'get_full_blockchain.php',
                    method: 'GET',
                    dataType: 'json',
                    success: function(chainResponse) {
                        if (chainResponse.success) {
                            renderBlocks(chainResponse.chain);
                        }
                    }
                });
            }

            function renderBlocks(blocks) {
                let html = '';

                // Display blocks in reverse order (newest first)
                blocks.reverse().forEach(function(block) {
                    html += '<div class="block-card">';
                    html += '<div class="block-header">';
                    html += '<span class="block-number">Block #' + block.index + '</span>';
                    html += '<span class="block-timestamp">' + new Date(block.timestamp * 1000).toLocaleString() + '</span>';
                    html += '</div>';

                    html += '<div class="block-hash">';
                    html += '<strong>Hash:</strong> ' + block.hash;
                    html += '</div>';

                    html += '<div class="block-hash">';
                    html += '<strong>Previous Hash:</strong> ' + block.previous_hash;
                    html += '</div>';

                    html += '<div class="block-hash">';
                    html += '<strong>Nonce:</strong> ' + block.nonce;
                    html += '</div>';

                    // Display tasks in this block
                    html += '<div class="task-data">';
                    html += '<strong>Transactions:</strong>';

                    let tasks = Array.isArray(block.task) ? block.task : [block.task];
                    tasks.forEach(function(task) {
                        html += '<div class="task-item">';
                        html += '<strong>Action:</strong> ' + task.action + '<br>';
                        html += '<strong>Task:</strong> ' + task.task + '<br>';
                        html += '<strong>Task ID:</strong> ' + task.id + '<br>';
                        html += '<strong>Timestamp:</strong> ' + new Date(task.timestamp * 1000).toLocaleString();
                        html += '</div>';
                    });

                    html += '</div>'; // task-data
                    html += '</div>'; // block-card
                });

                $('#blocks-container').html(html);
            }
        });
    </script>
</body>
</html>