@echo off
echo Setting up Task Planner Reminders...

:: Create the task using schtasks command
schtasks /create /tn "TaskPlannerReminders" /tr "C:\warmp\www\reminder\src\send_reminders.bat" /sc hourly /ru SYSTEM /f

if %ERRORLEVEL% EQU 0 (
    echo Task successfully created!
    echo The reminder system will run every hour.
) else (
    echo Failed to create the task. Please run this script as Administrator.
)

pause 