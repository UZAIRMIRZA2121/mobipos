@echo off
cd /d "%~dp0"

echo Checking storage link...
if not exist "public\storage\logos" (
    rmdir /s /q "public\storage" 2>NUL
    php artisan storage:link
)

echo Starting MobiPOS Server...
start /B php artisan serve

echo Waiting for server to start...
timeout /t 2 /nobreak > NUL

echo Opening MobiPOS in Chrome App Mode...
start chrome --app=http://127.0.0.1:8000
