@echo off
echo ========================================
echo    CBT SYSTEM - MULTI FOLDER STARTUP
echo ========================================
echo.

:: Set environment variables for optimization
set APP_ENV=local
set CACHE_DRIVER=file
set SESSION_DRIVER=file
set QUEUE_DRIVER=sync
set VITE_HMR_OVERLAY=false

:: Get current directory
set CBT_DIR=%CD%
set PMB_DIR=%CBT_DIR%\..\pmb
set PYTHON_DIR=C:\Users\DELL\Downloads\About AKTI\PROJECT\pyhton_cbt_client

echo Current CBT Directory: %CBT_DIR%
echo PMB Directory: %PMB_DIR%
echo Python Directory: %PYTHON_DIR%
echo.

:: Check if directories exist
if not exist "%PMB_DIR%" (
    echo ❌ PMB directory not found: %PMB_DIR%
    echo Please check if PMB folder exists in parent directory
    pause
    exit /b 1
)

if not exist "%PYTHON_DIR%" (
    echo ❌ Python CBT Client directory not found: %PYTHON_DIR%
    echo Please check if python_cbt_client folder exists at the specified path
    pause
    exit /b 1
)

echo [1/4] Starting Laravel CBT Server (Port 8001)...
start "Laravel CBT" cmd /k "cd /d %CBT_DIR% && php artisan serve --port=8001 --host=127.0.0.1"

echo [2/4] Starting Vite Dev Server (Port 5173)...
start "Vite Dev" cmd /k "cd /d %CBT_DIR% && npm run dev"

echo [3/4] Starting Python Face API (Port 5001)...
start "Python API" cmd /k "cd /d %PYTHON_DIR% && python face_verification_api.py"

echo [4/4] Starting PMB Server (Port 8000)...
start "PMB Server" cmd /k "cd /d %PMB_DIR% && php artisan serve --port=8000 --host=127.0.0.1"

echo.
echo ========================================
echo    ALL SERVICES STARTED!
echo ========================================
echo.
echo 📁 CBT System: %CBT_DIR%
echo 📁 PMB System: %PMB_DIR%
echo 📁 Python API: %PYTHON_DIR%
echo.
echo 🌐 CBT System: http://127.0.0.1:8001
echo 🎨 Vite Dev: http://127.0.0.1:5173
echo 🤖 Python API: http://127.0.0.1:5001
echo 📝 PMB System: http://127.0.0.1:8000
echo.
echo 💡 Tips:
echo - Close individual windows to stop specific services
echo - Use Ctrl+C in each window to stop gracefully
echo - Check task manager if services become unresponsive
echo.
pause 