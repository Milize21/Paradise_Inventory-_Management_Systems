@echo off
REM ============================================================
REM  Buka port 8000 di Windows Firewall agar Inventory IMS bisa
REM  diakses dari HP lewat WiFi/LAN. Jalankan SEKALI SAJA.
REM  Butuh admin -> akan muncul prompt UAC, klik "Yes".
REM ============================================================

REM Cek apakah sudah admin; kalau belum, minta elevasi (UAC).
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo Meminta hak admin (UAC)...
    powershell -NoProfile -Command "Start-Process '%~f0' -Verb RunAs"
    exit /b
)

echo Membuka port 8000 (TCP, inbound, semua profil)...
netsh advfirewall firewall delete rule name="Laravel IMS 8000" >nul 2>&1
netsh advfirewall firewall add rule name="Laravel IMS 8000" dir=in action=allow protocol=TCP localport=8000 profile=any

echo.
echo Selesai. Port 8000 terbuka (Private + Public: WiFi kantor & hotspot HP).
echo Sekarang HP (di WiFi yang sama) bisa akses http://IP-LAPTOP:8000
echo.
pause
