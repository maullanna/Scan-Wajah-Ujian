@echo off
echo ========================================
echo    STARTING PYTHON API ONLY
echo ========================================
echo.

:: Get current directory and Python directory
set CBT_DIR=%CD%
set PYTHON_DIR=C:\Users\DELL\Downloads\About AKTI\PROJECT\pyhton_cbt_client

echo Current CBT Directory: %CBT_DIR%
echo Python Directory: %PYTHON_DIR%
echo.

:: Check if Python directory exists
if not exist "%PYTHON_DIR%" (
    echo ❌ Python CBT Client directory not found: %PYTHON_DIR%
    echo Please check if python_cbt_client folder exists at the specified path
    echo Expected path: C:\Users\DELL\Downloads\About AKTI\PROJECT\pyhton_cbt_client
    pause
    exit /b 1
)

:: Check if Python file exists
if not exist "%PYTHON_DIR%\face_verification_api.py" (
    echo ❌ face_verification_api.py not found in: %PYTHON_DIR%
    echo Please check if the Python API file exists
    pause
    exit /b 1
)

echo [1/1] Starting Python Face API (Port 5001)...
echo.
echo 📁 Python Directory: %PYTHON_DIR%
echo 🤖 Python API URL: http://127.0.0.1:5001
echo.
echo Starting Python API...
start "Python API" cmd /k "cd /d %PYTHON_DIR% && python face_verification_api.py"

echo.
echo ✅ Python API started successfully!
echo 💡 Close the Python window to stop the API
echo.
pause 