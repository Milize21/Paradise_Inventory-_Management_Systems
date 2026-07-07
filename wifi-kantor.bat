@echo off
REM ============================================================
REM  Kembalikan Wi-Fi ke IP STATIK jaringan kantor.
REM  Pakai ini saat balik konek ke WiFi kantor (wifi.pp).
REM  Butuh admin -> akan muncul UAC, klik "Yes".
REM ============================================================
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo Meminta hak admin (UAC)...
    powershell -NoProfile -Command "Start-Process '%~f0' -Verb RunAs"
    exit /b
)

echo Mengembalikan Wi-Fi ke IP statik kantor 172.16.2.163 ...
netsh interface ip set address name="Wi-Fi" static 172.16.2.163 255.255.255.0 172.16.2.254
netsh interface ip set dns name="Wi-Fi" static 122.144.1.1
netsh interface ip add dns name="Wi-Fi" 122.144.2.2 index=2

echo.
echo Selesai. Wi-Fi kembali ke IP statik kantor.
echo.
pause
