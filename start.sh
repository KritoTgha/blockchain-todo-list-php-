#!/bin/bash

echo "🚀 Starting Blockchain Todo List Application..."
echo ""

# Check if MySQL is running
if ! command -v mysql &> /dev/null; then
    echo "⚠️  MySQL not found. Please install MySQL first."
    echo "   On macOS: brew install mysql"
    echo "   Then start: brew services start mysql"
    exit 1
fi

# Start MySQL if not running (macOS)
if pgrep -x "mysqld" > /dev/null; then
    echo "✅ MySQL is running"
else
    echo "🔄 Starting MySQL..."
    brew services start mysql 2>/dev/null || echo "Please start MySQL manually"
    sleep 2
fi

# Create database if it doesn't exist
echo "🗄️  Setting up database..."
mysql -u root -e "CREATE DATABASE IF NOT EXISTS todolist;" 2>/dev/null || echo "⚠️  Database setup skipped (MySQL might need password)"

# Import database schema
echo "📊 Importing database schema..."
mysql -u root todolist < database.sql 2>/dev/null || echo "⚠️  Schema import skipped"

# Make sure blockchain data file is writable
touch blockchain_data.json
chmod 666 blockchain_data.json

echo "✅ Setup complete!"
echo ""
echo "🌐 Starting PHP development server..."
echo "📱 Application: http://localhost:8000"
echo "🔗 Blockchain Explorer: http://localhost:8000/blockchain_explorer.php"
echo "⚙️  Setup Wizard: http://localhost:8000/setup.php"
echo ""
echo "Press Ctrl+C to stop the server"
echo ""

# Start PHP server
php -S localhost:8000