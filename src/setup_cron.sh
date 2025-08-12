#!/bin/bash

# Get the absolute path of the cron.php file
SCRIPT_PATH="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)/cron.php"

# Create the CRON job to run every hour
(crontab -l 2>/dev/null; echo "0 * * * * php $SCRIPT_PATH") | crontab -

echo "CRON job has been set up to run cron.php every hour."

# Make the script executable
chmod +x "$SCRIPT_PATH"

echo "Setup complete. Task reminders will be sent every hour." 