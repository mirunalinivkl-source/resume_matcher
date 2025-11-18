@echo off
REM Simple helper to build and deploy this app to Fly.io

REM Make sure flyctl is installed and you're logged in: https://fly.io/docs/hands-on/install-flyctl/
echo This helper will attempt to deploy the app using Fly.io.

set /p APPNAME=Enter Fly app name (will be created if not exists): 
if "%APPNAME%"=="" (
  echo App name is required.
  goto :eof
)

REM Build image locally
docker build -t %APPNAME%:latest .

REM Create app (if not exists)
flyctl apps create %APPNAME% || echo App may already exist, continuing...

REM Deploy using local image
flyctl deploy --local-only --image %APPNAME%:latest --app %APPNAME%

echo Deployment command completed. Use `flyctl open --app %APPNAME%` to open the app.
