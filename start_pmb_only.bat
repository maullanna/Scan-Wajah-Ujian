@echo off
echo ========================================
echo    STARTING PMB SERVER ONLY
echo ========================================
echo.

:: Get current directory and PMB directory
set CBT_DIR=%CD%
set PMB_DIR=%CBT_DIR%\..\pmb

echo Current CBT Directory: %CBT_DIR%
echo PMB Directory: %PMB_DIR%
echo.

:: Check if PMB directory exists
if not exist "%PMB_DIR%" (
    echo ❌ PMB directory not found: %PMB_DIR%
    echo Please check if PMB folder exists in parent directory
    echo Expected structure:
    echo   c:\laragon\www\
    echo   ├── cbt.ac.id-main\     (current folder)
    echo   └── pmb\                (PMB folder)
    pause
    exit /b 1
)

echo [1/1] Starting PMB Server (Port 8000)...
echo.
echo 📁 PMB Directory: %PMB_DIR%
echo 🌐 PMB URL: http://127.0.0.1:8000
echo.
echo Starting server...
start "PMB Server" cmd /k "cd /d %PMB_DIR% && php artisan serve --port=8000 --host=127.0.0.1"

echo.
echo ✅ PMB Server started successfully!
echo 💡 Close the PMB window to stop the server
echo.
pause 