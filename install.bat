@echo off
REM ========================================
REM Resume Matcher - Installation Script
REM Automated setup for Windows + XAMPP
REM ========================================

echo.
echo ========================================
echo   Resume Matcher - Installation Script
echo ========================================
echo.

REM Check if running as administrator
net session >nul 2>&1
if %errorLevel% neq 0 (
    echo ERROR: Please run this script as Administrator!
    echo Right-click and select "Run as administrator"
    pause
    exit /b 1
)

REM Set variables
set XAMPP_DIR=C:\xampp
set PROJECT_NAME=resume_matcher
set PROJECT_DIR=%XAMPP_DIR%\htdocs\%PROJECT_NAME%

echo Step 1: Checking XAMPP installation...
if not exist "%XAMPP_DIR%" (
    echo ERROR: XAMPP not found at %XAMPP_DIR%
    echo Please install XAMPP first from https://www.apachefriends.org/
    pause
    exit /b 1
)
echo [OK] XAMPP found!

echo.
echo Step 2: Checking Python installation...
python --version >nul 2>&1
if %errorLevel% neq 0 (
    echo WARNING: Python not found in PATH!
    echo Please install Python 3.x from https://www.python.org/
    echo Make sure to check "Add Python to PATH" during installation
    pause
) else (
    echo [OK] Python found!
    python --version
)

echo.
echo Step 3: Checking project directory...
if exist "%PROJECT_DIR%" (
    echo Project directory already exists: %PROJECT_DIR%
    echo This script assumes files are already copied there.
) else (
    echo ERROR: Project directory not found: %PROJECT_DIR%
    echo Please copy the resume_matcher folder to %XAMPP_DIR%\htdocs\
    pause
    exit /b 1
)

echo.
echo Step 4: Starting XAMPP services...
echo Starting Apache...
"%XAMPP_DIR%\apache\bin\httpd.exe" -k start >nul 2>&1
timeout /t 2 /nobreak >nul

echo Starting MySQL...
"%XAMPP_DIR%\mysql\bin\mysqld.exe" --defaults-file="%XAMPP_DIR%\mysql\bin\my.ini" --standalone >nul 2>&1
timeout /t 3 /nobreak >nul

echo [OK] Services started!

echo.
echo Step 5: Setting folder permissions...
icacls "%PROJECT_DIR%\assets\uploads" /grant Users:F /T >nul 2>&1
echo [OK] Permissions set for uploads folder!

echo.
echo Step 6: Creating database...
echo Please follow these manual steps:
echo 1. Open http://localhost/phpmyadmin in your browser
echo 2. Click on "SQL" tab
echo 3. Copy all content from database.sql file
echo 4. Paste and click "Go"
echo.
set /p CONTINUE="Press Enter after completing database setup..."

echo.
echo ========================================
echo   Installation Complete!
echo ========================================
echo.
echo Your application is ready at:
echo http://localhost/%PROJECT_NAME%
echo.
echo Demo Login Credentials:
echo Email: admin@resumematcher.com
echo Password: admin123
echo.
echo Opening application in browser...
timeout /t 2 /nobreak >nul
start http://localhost/%PROJECT_NAME%

echo.
echo For troubleshooting, see:
echo - README.md
echo - SETUP_GUIDE.txt
echo - DEPLOYMENT_CHECKLIST.md
echo.
pause
