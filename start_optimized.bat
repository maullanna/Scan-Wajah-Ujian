@echo off
echo ========================================
echo    CBT SYSTEM - OPTIMIZED STARTUP
echo ========================================
echo.

:: Set environment variables for optimization
set APP_ENV=local
set CACHE_DRIVER=file
set SESSION_DRIVER=file
set QUEUE_DRIVER=sync
set VITE_HMR_OVERLAY=false

echo [1/4] Starting Laravel Server (Port 8001)...
start "Laravel CBT" cmd /k "php artisan serve --port=8001 --host=127.0.0.1"

echo [2/4] Starting Vite Dev Server (Port 5173)...
start "Vite Dev" cmd /k "npm run dev"

echo [3/4] Starting Python Face API (Port 5001)...
start "Python API" cmd /k "python face_verification_api.py"

echo [4/4] Starting PMB Server (Port 8000)...
start "PMB Server" cmd /k "cd ../pmb && php artisan serve --port=8000 --host=127.0.0.1"

echo.
echo ========================================
echo    ALL SERVICES STARTED!
echo ========================================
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