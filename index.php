<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blockchain Todo List</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="scripts.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <h1>🔗 Blockchain Todo List</h1>
            <p class="subtitle">Decentralized Task Management</p>
        </header>

        <div id="blockchain-status">
            <div class="blockchain-info">Loading blockchain status...</div>
        </div>

        <div class="task-section">
            <form id="task-form">
                <input type="text" id="task" placeholder="Enter new task..." required>
                <button type="submit" class="btn-add">Add Task</button>
            </form>
        </div>

        <div class="tasks-container">
            <h2>Your Tasks</h2>
            <ul id="task-list">
                <!-- Tasks will be loaded here by AJAX -->
            </ul>
        </div>

        <footer>
            <p>Powered by PHP Blockchain Technology | All tasks secured on blockchain</p>
        </footer>
    </div>
</body>
</html>
