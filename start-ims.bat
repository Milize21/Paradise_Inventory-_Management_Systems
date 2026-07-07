@echo off
title Inventory IMS - Server
cd /d "%~dp0"

REM Pastikan app pakai aset hasil build, bukan Vite dev server yang mati.
REM File public\hot tertinggal dari "npm run dev" bikin semua CSS/JS 404 (tampilan polos).
if exist "public\hot" del /f /q "public\hot"

set PHP=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe
set MYSQL_DIR=C:\laragon\bin\mysql\mysql-8.4.3-winx64

REM Nyalakan MySQL kalau belum jalan
tasklist /FI "IMAGENAME eq mysqld.exe" | find /I "mysqld.exe" >nul
if errorlevel 1 (
    echo Menyalakan MySQL...
    start "MySQL - Inventory IMS" /MIN "%MYSQL_DIR%\bin\mysqld.exe" --defaults-file="%MYSQL_DIR%\my.ini"
    timeout /t 5 /nobreak >nul
) else (
    echo MySQL sudah jalan.
)

REM Deteksi IP Wi-Fi laptop untuk akses dari HP
for /f %%i in ('powershell -NoProfile -Command "(Get-NetIPAddress -AddressFamily IPv4 ^| Where-Object { $_.InterfaceAlias -like 'Wi-Fi*' -and $_.IPAddress -notlike '169.254.*' } ^| Select-Object -First 1 -ExpandProperty IPAddress)"') do set LANIP=%%i

REM Buka browser di laptop setelah server siap
start "" cmd /c "timeout /t 3 /nobreak >nul & start http://127.0.0.1:8000"

echo ============================================================
echo  Inventory IMS berjalan.
echo   Di laptop : http://127.0.0.1:8000
echo   Dari HP   : http://%LANIP%:8000   (HP harus 1 WiFi dgn laptop)
echo  Jika HP tidak bisa akses, jalankan allow-firewall-hp.bat (sekali).
echo  Tutup jendela ini untuk menghentikan server.
echo ============================================================
"%PHP%" artisan serve --host=0.0.0.0 --port=8000
