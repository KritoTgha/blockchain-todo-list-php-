$(document).ready(function() {
    loadTasks();
    loadBlockchainInfo();

    // Add task
    $('#task-form').on('submit', function(e) {
        e.preventDefault();
        let task = $('#task').val();
        if (task) {
            $.ajax({
                url: 'add_task.php',
                method: 'POST',
                data: { task: task },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#task').val('');
                        loadTasks();
                        loadBlockchainInfo();

                        // Show blockchain notification
                        if (response.blockchain_verified) {
                            showNotification('Task added and verified on blockchain!', 'success');
                        } else {
                            showNotification('Task added successfully', 'info');
                        }
                    } else {
                        showNotification('Error: ' + response.error, 'error');
                    }
                },
                error: function() {
                    showNotification('Error adding task', 'error');
                }
            });
        }
    });

    // Edit task
    $(document).on('click', '.editTask', function() {
        let id = $(this).data('id');
        let newTask = prompt('Enter new task description:');
        if (newTask) {
            $.ajax({
                url: 'edit_task.php',
                method: 'POST',
                data: { id: id, task: newTask },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        loadTasks();
                        loadBlockchainInfo();
                        showNotification('Task updated on blockchain', 'success');
                    } else {
                        showNotification('Error: ' + response.error, 'error');
                    }
                },
                error: function() {
                    showNotification('Error updating task', 'error');
                }
            });
        }
    });

    // Delete task
    $(document).on('click', '.deleteTask', function() {
        let id = $(this).data('id');
        if (confirm('Are you sure you want to delete this task?')) {
            $.ajax({
                url: 'delete_task.php',
                method: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        loadTasks();
                        loadBlockchainInfo();
                        showNotification('Task deleted and recorded on blockchain', 'success');
                    } else {
                        showNotification('Error: ' + response.error, 'error');
                    }
                },
                error: function() {
                    showNotification('Error deleting task', 'error');
                }
            });
        }
    });

    // Verify task on blockchain
    $(document).on('click', '.verifyTask', function() {
        let id = $(this).data('id');
        $.ajax({
            url: 'verify_task.php',
            method: 'GET',
            data: { task_id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.verified) {
                    let info = response.blockchain_info;
                    showNotification(
                        '✓ Verified on Blockchain!\n' +
                        'Block: #' + info.block_index + '\n' +
                        'Hash: ' + info.block_hash.substring(0, 20) + '...\n' +
                        'Timestamp: ' + info.timestamp,
                        'success'
                    );
                } else {
                    showNotification('Task not found on blockchain', 'warning');
                }
            },
            error: function() {
                showNotification('Error verifying task', 'error');
            }
        });
    });

    function loadTasks() {
        $.ajax({
            url: 'get_tasks.php',
            method: 'GET',
            success: function(response) {
                $('#task-list').html(response);
            }
        });
    }

    function loadBlockchainInfo() {
        $.ajax({
            url: 'blockchain_info.php',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    updateBlockchainDisplay(response.blockchain);
                }
            }
        });
    }

    function updateBlockchainDisplay(blockchain) {
        let blockchainInfo = `
            <div class="blockchain-info">
                <h3>Blockchain Status</h3>
                <div class="stats">
                    <div class="stat">
                        <span class="label">Total Blocks:</span>
                        <span class="value">${blockchain.total_blocks}</span>
                    </div>
                    <div class="stat">
                        <span class="label">Total Tasks:</span>
                        <span class="value">${blockchain.total_tasks}</span>
                    </div>
                    <div class="stat">
                        <span class="label">Chain Valid:</span>
                        <span class="value ${blockchain.is_valid ? 'valid' : 'invalid'}">
                            ${blockchain.is_valid ? '✓ Yes' : '✗ No'}
                        </span>
                    </div>
                    <div class="stat">
                        <span class="label">Latest Hash:</span>
                        <span class="value hash">${blockchain.latest_hash.substring(0, 16)}...</span>
                    </div>
                </div>
            </div>
        `;

        $('#blockchain-status').html(blockchainInfo);
    }

    function showNotification(message, type) {
        let notification = $(`
            <div class="notification ${type}">
                <div class="notification-content">
                    <span class="close-btn">&times;</span>
                    <p>${message.replace(/\n/g, '<br>')}</p>
                </div>
            </div>
        `);

        $('body').append(notification);

        // Auto remove after 5 seconds
        setTimeout(function() {
            notification.fadeOut(function() {
                $(this).remove();
            });
        }, 5000);

        // Close button
        notification.find('.close-btn').on('click', function() {
            notification.fadeOut(function() {
                $(this).remove();
            });
        });
    }

    // Load blockchain info periodically
    setInterval(loadBlockchainInfo, 30000); // Every 30 seconds
});
