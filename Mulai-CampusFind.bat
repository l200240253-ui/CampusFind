@echo off
setlocal
cd /d "%~dp0"
set "PHP_EXE=php"
if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"
"%PHP_EXE%" -v >nul 2>&1
if errorlevel 1 (
    echo PHP tidak ditemukan. Periksa lokasi XAMPP dalam berkas ini atau PATH Windows.
    pause
    exit /b 1
)
"%PHP_EXE%" siapkan-demo.php
if errorlevel 1 (
    pause
    exit /b 1
)
echo.
echo Buka http://127.0.0.1:8000 di browser setelah server siap.
echo Pertahankan jendela ini selama menggunakan CampusFind. Tekan Ctrl+C untuk berhenti.
"%PHP_EXE%" artisan serve --host=127.0.0.1 --port=8000 --tries=1
if errorlevel 1 pause
endlocal
