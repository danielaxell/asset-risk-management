#!/bin/bash

echo "Starting Asset Risk Management Development Environment..."
echo

echo "Installing PHP dependencies..."
composer install

echo
echo "Installing Node.js dependencies..."
npm install

echo
echo "Generating application key..."
php artisan key:generate

echo
echo "Creating database file..."
if [ ! -f "database/database.sqlite" ]; then
    touch database/database.sqlite
    echo "Database file created."
else
    echo "Database file already exists."
fi

echo
echo "Running database migrations..."
php artisan migrate

echo
echo "Building frontend assets..."
npm run build

echo
echo "Starting development servers..."
echo "Laravel server will run on http://localhost:8000"
echo "Vite dev server will run on http://localhost:5173"
echo

# Start Laravel server in background
php artisan serve &
LARAVEL_PID=$!

# Wait a moment then start Vite
sleep 3
npm run dev &
VITE_PID=$!

echo
echo "Development environment started!"
echo "Open http://localhost:8000 in your browser"
echo "Press Ctrl+C to stop all servers"
echo

# Wait for user to stop
wait
