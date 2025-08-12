@echo off
cd /d C:\warmp\www\reminder\src

:: Create a timestamp for the log
set TIMESTAMP=%date:~-4,4%%date:~-10,2%%date:~-7,2%_%time:~0,2%%time:~3,2%%time:~6,2%
set TIMESTAMP=%TIMESTAMP: =0%

:: Run the PHP script and log output
php send_reminders.php > batch_log_%TIMESTAMP%.txt 2>&1

:: Check if the script ran successfully
if %ERRORLEVEL% EQU 0 (
    echo Reminder script completed successfully at %TIMESTAMP%
) else (
    echo Reminder script failed at %TIMESTAMP%
) 