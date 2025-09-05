@echo off
echo Starting Asset Risk Management Development Environment...
echo.

echo Installing PHP dependencies...
composer install

echo.
echo Installing Node.js dependencies...
npm install

echo.
echo Generating application key...
php artisan key:generate

echo.
echo Creating database file...
if not exist "database\database.sqlite" (
    type nul > "database\database.sqlite"
    echo Database file created.
) else (
    echo Database file already exists.
)

echo.
echo Running database migrations...
php artisan migrate

echo.
echo Building frontend assets...
npm run build

echo.
echo Starting development servers...
echo Laravel server will run on http://localhost:8000
echo Vite dev server will run on http://localhost:5173
echo.

start "Laravel Server" cmd /k "php artisan serve"
timeout /t 3 /nobreak > nul
start "Vite Dev Server" cmd /k "npm run dev"

echo.
echo Development environment started!
echo Open http://localhost:8000 in your browser
echo.
pause
