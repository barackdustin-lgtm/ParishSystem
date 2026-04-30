@echo off
echo Stopping System...

taskkill /f /im mysqld.exe
taskkill /f /im php.exe

echo System Stopped
pause