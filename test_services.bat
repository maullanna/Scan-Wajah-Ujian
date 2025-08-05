@echo off
chcp 65001 >nul
echo ========================================
echo    TESTING SERVICES STATUS
echo ========================================
echo.

:: Get current directory
set CBT_DIR=%CD%
set PMB_DIR=%CBT_DIR%\..\pmb
set PYTHON_DIR=C:\Users\DELL\Downloads\About AKTI\PROJECT\pyhton_cbt_client

echo CBT Directory: %CBT_DIR%
echo PMB Directory: %PMB_DIR%
echo Python Directory: %PYTHON_DIR%
echo.

:: Check if directories exist
if exist "%PMB_DIR%" (
    echo [OK] PMB folder found
) else (
    echo [ERROR] PMB folder not found
)

if exist "%PYTHON_DIR%" (
    echo [OK] Python folder found
) else (
    echo [ERROR] Python folder not found
)

echo.
echo ========================================
echo    CHECKING RUNNING SERVICES
echo ========================================
echo.

:: Check PHP processes
echo Checking PHP processes...
tasklist | findstr php
echo.

:: Check Node processes
echo Checking Node processes...
tasklist | findstr node
echo.

:: Check Python processes
echo Checking Python processes...
tasklist | findstr python
echo.

echo ========================================
echo    CHECKING PORTS
echo ========================================
echo.

:: Check ports
echo Checking port 8000 (PMB)...
netstat -ano | findstr :8000
echo.

echo Checking port 8001 (CBT)...
netstat -ano | findstr :8001
echo.

echo Checking port 5001 (Python)...
netstat -ano | findstr :5001
echo.

echo Checking port 5173 (Vite)...
netstat -ano | findstr :5173
echo.

echo ========================================
echo    TEST COMPLETE
echo ========================================
echo.
pause 