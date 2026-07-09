@echo off
REM ============================================================
REM  Auto-backup database Inventory IMS (project ASLI).
REM  Dump -> D:\Backup_Inventory\ , simpan 14 hari terakhir.
REM  Bisa dijalankan manual atau via Windows Task Scheduler.
REM ============================================================
setlocal
set "DUMP=C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqldump.exe"
set "DB=inventory_ims"
set "OUTDIR=D:\Backup_Inventory"
set "KEEPDAYS=14"

if not exist "%OUTDIR%" mkdir "%OUTDIR%"

for /f %%t in ('powershell -NoProfile -Command "Get-Date -Format yyyyMMdd_HHmmss"') do set "STAMP=%%t"
set "FILE=%OUTDIR%\%DB%_%STAMP%.sql"

"%DUMP%" -u root --single-transaction --routines --triggers --databases %DB% > "%FILE%" 2>> "%OUTDIR%\backup-errors.log"
set "RC=%errorlevel%"

set "SIZE=0"
if exist "%FILE%" for %%A in ("%FILE%") do set "SIZE=%%~zA"

if "%RC%"=="0" if %SIZE% GTR 500 goto :ok
echo [%date% %time%] FAIL %DB% ^(rc=%RC% size=%SIZE% bytes - lihat backup-errors.log^) >> "%OUTDIR%\backup.log"
if exist "%FILE%" del "%FILE%"
goto :retention
:ok
echo [%date% %time%] OK   %DB% ^(%SIZE% bytes^) -^> %FILE% >> "%OUTDIR%\backup.log"
:retention

REM Hapus backup DB ini yang lebih tua dari KEEPDAYS hari
forfiles /p "%OUTDIR%" /m "%DB%_*.sql" /d -%KEEPDAYS% /c "cmd /c del @path" >nul 2>&1
endlocal
