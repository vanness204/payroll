@echo off
setlocal EnableExtensions

title RECOVERY DATABASE ABSENSI PAYROLL

set "MYSQLBIN=D:\laragon\bin\mysql\mysql-8.0.30-winx64\bin"
set "DATADIR=D:\laragon\data\mysql-8"
set "RECOVERY_DB=absensi_payroll_recovery"

echo ==========================================================
echo   RECOVERY DATABASE ABSENSI PAYROLL
echo ==========================================================
echo.
echo Database asli TIDAK akan disentuh.
echo Target recovery: %RECOVERY_DB%
echo.

echo [1/5] Membuat database recovery...
"%MYSQLBIN%\mysql.exe" -u root -p -e "CREATE DATABASE IF NOT EXISTS %RECOVERY_DB% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if errorlevel 1 (
    echo.
    echo GAGAL membuat database recovery.
    pause
    exit /b 1
)

echo.
echo [2/5] Menyiapkan daftar binary log...
set "LOGS="

for /L %%N in (11,1,52) do (
    set "LOGS=!LOGS! "%DATADIR%\binlog.0000%%N""
)

set "LOGS=%DATADIR%\binlog.000053"

echo.
echo [3/5] Memutar binary log lama...
echo.
echo STOP POSITION : 86778
echo TARGET        : %RECOVERY_DB%
echo.

"%MYSQLBIN%\mysqlbinlog.exe" ^
 --skip-gtids ^
 --rewrite-db="absensi_payroll->%RECOVERY_DB%" ^
 --stop-position=86778 ^
 "%DATADIR%\binlog.000011" ^
 "%DATADIR%\binlog.000012" ^
 "%DATADIR%\binlog.000013" ^
 "%DATADIR%\binlog.000014" ^
 "%DATADIR%\binlog.000015" ^
 "%DATADIR%\binlog.000016" ^
 "%DATADIR%\binlog.000017" ^
 "%DATADIR%\binlog.000018" ^
 "%DATADIR%\binlog.000019" ^
 "%DATADIR%\binlog.000020" ^
 "%DATADIR%\binlog.000021" ^
 "%DATADIR%\binlog.000022" ^
 "%DATADIR%\binlog.000023" ^
 "%DATADIR%\binlog.000024" ^
 "%DATADIR%\binlog.000025" ^
 "%DATADIR%\binlog.000026" ^
 "%DATADIR%\binlog.000027" ^
 "%DATADIR%\binlog.000028" ^
 "%DATADIR%\binlog.000029" ^
 "%DATADIR%\binlog.000030" ^
 "%DATADIR%\binlog.000031" ^
 "%DATADIR%\binlog.000032" ^
 "%DATADIR%\binlog.000033" ^
 "%DATADIR%\binlog.000034" ^
 "%DATADIR%\binlog.000035" ^
 "%DATADIR%\binlog.000036" ^
 "%DATADIR%\binlog.000037" ^
 "%DATADIR%\binlog.000038" ^
 "%DATADIR%\binlog.000039" ^
 "%DATADIR%\binlog.000040" ^
 "%DATADIR%\binlog.000041" ^
 "%DATADIR%\binlog.000042" ^
 "%DATADIR%\binlog.000043" ^
 "%DATADIR%\binlog.000044" ^
 "%DATADIR%\binlog.000045" ^
 "%DATADIR%\binlog.000046" ^
 "%DATADIR%\binlog.000047" ^
 "%DATADIR%\binlog.000048" ^
 "%DATADIR%\binlog.000049" ^
 "%DATADIR%\binlog.000050" ^
 "%DATADIR%\binlog.000051" ^
 "%DATADIR%\binlog.000052" ^
 "%DATADIR%\binlog.000053" ^
 | "%MYSQLBIN%\mysql.exe" -u root -p --binary-mode

if errorlevel 1 (
    echo.
    echo ==========================================================
    echo RECOVERY GAGAL / TERHENTI.
    echo ==========================================================
    echo.
    echo Database recovery TIDAK akan dihapus.
    echo Kirim pesan error merah/terakhir dari jendela ini.
    pause
    exit /b 1
)

echo.
echo [4/5] Memeriksa jumlah tabel recovery...
"%MYSQLBIN%\mysql.exe" -u root -p -e "SELECT table_schema, COUNT(*) AS jumlah_tabel FROM information_schema.tables WHERE table_schema='%RECOVERY_DB%' GROUP BY table_schema;"

echo.
echo [5/5] Memeriksa jumlah data utama...
"%MYSQLBIN%\mysql.exe" -u root -p -e "USE %RECOVERY_DB%; SELECT 'employees' AS tabel, COUNT(*) AS jumlah FROM employees UNION ALL SELECT 'departments', COUNT(*) FROM departments UNION ALL SELECT 'employee_schedules', COUNT(*) FROM employee_schedules UNION ALL SELECT 'attendances', COUNT(*) FROM attendances UNION ALL SELECT 'users', COUNT(*) FROM users;"

echo.
echo ==========================================================
echo RECOVERY SELESAI
echo ==========================================================
echo.
echo Database lama hasil recovery:
echo %RECOVERY_DB%
echo.
echo JANGAN menghapus database ini.
echo JANGAN menjalankan migrate:fresh.
echo.
pause