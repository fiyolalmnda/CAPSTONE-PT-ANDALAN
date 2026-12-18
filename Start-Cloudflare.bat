@echo off
cd /d "%~dp0"
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0start-cloudflare.ps1"
if errorlevel 1 (
    echo.
    echo Terjadi kendala saat menjalankan Cloudflare Tunnel.
    pause
)

