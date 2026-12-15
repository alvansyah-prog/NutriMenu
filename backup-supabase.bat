@echo off
REM Backup mingguan database Supabase NutriMenu (dijalankan Windows Task Scheduler).
REM Hasil: storage\app\backup-supabase\supabase-*.sql  |  Log: storage\logs\backup-supabase.log
cd /d "%~dp0"
echo ===== %date% %time% ===== >> "storage\logs\backup-supabase.log"
"C:\laragon\bin\php\php-8.3.28-Win32-vs16-x64\php.exe" artisan nutrimenu:backup-supabase --no-ansi >> "storage\logs\backup-supabase.log" 2>&1
