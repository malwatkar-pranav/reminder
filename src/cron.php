<?php
require_once 'functions.php';

// This script should be run by CRON every hour
// It sends task reminders to all verified subscribers and resubscription reminders to unsubscribed users

// Log the start of the reminder process
$logFile = __DIR__ . '/cron.log';
$timestamp = date('Y-m-d H:i:s');
file_put_contents($logFile, "[$timestamp] Starting reminder process\n", FILE_APPEND);

try {
    // Send reminders to all subscribers
    sendTaskReminders();
    file_put_contents($logFile, "[$timestamp] Successfully sent task reminders\n", FILE_APPEND);
    
    // Send resubscription reminders to unsubscribed users
    sendSubscriptionReminders();
    file_put_contents($logFile, "[$timestamp] Successfully sent subscription reminders\n", FILE_APPEND);
} catch (Exception $e) {
    // Log any errors
    file_put_contents($logFile, "[$timestamp] Error: " . $e->getMessage() . "\n", FILE_APPEND);
} 