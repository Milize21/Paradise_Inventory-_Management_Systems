@echo off
REM ============================================================
REM  Ubah Wi-Fi ke IP OTOMATIS (DHCP).
REM  Pakai ini saat konek hotspot HP atau WiFi rumah biasa.
REM  Butuh admin -> akan muncul UAC, klik "Yes".
REM ============================================================
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo Meminta hak admin (UAC)...
    powershell -NoProfile -Command "Start-Process '%~f0' -Verb RunAs"
    exit /b
)

echo Mengubah Wi-Fi ke IP otomatis (DHCP)...
netsh interface ip set address name="Wi-Fi" source=dhcp
netsh interface ip set dns name="Wi-Fi" source=dhcp
ipconfig /renew "Wi-Fi" >nul

echo.
echo === IP laptop sekarang (berikan ke HP) ===
powershell -NoProfile -Command "Get-NetIPAddress -AddressFamily IPv4 -InterfaceAlias 'Wi-Fi' | Where-Object { $_.IPAddress -notlike '169.254.*' } | ForEach-Object { 'http://' + $_.IPAddress + ':8000' }"
echo.
pause
