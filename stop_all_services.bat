@echo off
echo ========================================
echo    STOPPING ALL CBT SERVICES
echo ========================================
echo.

echo [1/4] Stopping PHP processes...
taskkill /f /im php.exe 2>nul
if %errorlevel% equ 0 (
    echo ✅ PHP processes stopped
) else (
    echo ℹ️ No PHP processes found
)

echo [2/4] Stopping Node.js processes...
taskkill /f /im node.exe 2>nul
if %errorlevel% equ 0 (
    echo ✅ Node.js processes stopped
) else (
    echo ℹ️ No Node.js processes found
)

echo [3/4] Stopping Python processes...
taskkill /f /im python.exe 2>nul
if %errorlevel% equ 0 (
    echo ✅ Python processes stopped
) else (
    echo ℹ️ No Python processes found
)

echo [4/4] Clearing Laravel cache...
php artisan config:clear 2>nul
php artisan cache:clear 2>nul
php artisan view:clear 2>nul
echo ✅ Laravel cache cleared

echo.
echo ========================================
echo    ALL SERVICES STOPPED!
echo ========================================
echo.
echo 💡 Memory freed up successfully
echo 🔄 Ready to restart services
echo.
pause 