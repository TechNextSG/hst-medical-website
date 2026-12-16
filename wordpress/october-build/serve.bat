@echo off
rem Local WordPress for the HST Medical build -> http://localhost:3974
rem Starts MariaDB (127.0.0.1:3307) in the background if it is not already running, then the PHP server.
cd /d "%~dp0"
tasklist /FI "IMAGENAME eq mariadbd.exe" | find /I "mariadbd.exe" >nul
if errorlevel 1 (
  start "hst-mariadb" /MIN "%~dp0mariadb\bin\mariadbd.exe" --defaults-file="%~dp0mariadb-data\my.ini" --console
  ping -n 4 127.0.0.1 >nul
)
"%~dp0php\php.exe" -c "%~dp0php\php.ini" -S localhost:3974 -t "%~dp0wordpress" "%~dp0router.php"
