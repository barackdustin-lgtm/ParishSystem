@echo off
echo Starting Parish System...

:: Start MySQL
start "" cmd /k "cd database\mysql\bin && mysqld --console"

:: Wait for MySQL
timeout /t 8 > nul

:: Start Laravel (LAN ENABLED)
start "" cmd /k "php artisan serve --host=0.0.0.0 --port=8000"

:: Scheduler
start "" cmd /k "php artisan schedule:work"

echo System Started!
pause