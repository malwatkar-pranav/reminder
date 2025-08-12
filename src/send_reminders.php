<?php
require_once 'functions.php';

// Set up logging
$logFile = __DIR__ . '/reminder.log';
function writeLog($message) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message" . PHP_EOL;
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

writeLog("Starting task reminder process");

try {
    // Get all subscribers
    $subscribers = readFileAsArray(SUBSCRIBERS_FILE);
    
    if (empty($subscribers)) {
        writeLog("No subscribers found");
        exit;
    }
    
    writeLog("Found " . count($subscribers) . " subscribers");
    
    // Get all tasks
    $tasks = getAllTasks();
    
    // Filter pending tasks
    $pendingTasks = array_filter($tasks, function($task) {
        return !$task['completed'];
    });
    
    if (empty($pendingTasks)) {
        writeLog("No pending tasks found");
        exit;
    }
    
    writeLog("Found " . count($pendingTasks) . " pending tasks");
    
    // Send reminders to each subscriber
    $successCount = 0;
    $failCount = 0;
    
    foreach ($subscribers as $email) {
        if (sendTaskEmail($email, $pendingTasks)) {
            writeLog("Successfully sent reminder to: " . $email);
            $successCount++;
        } else {
            writeLog("Failed to send reminder to: " . $email);
            $failCount++;
        }
    }
    
    writeLog("Reminder process completed. Success: $successCount, Failed: $failCount");
    
} catch (Exception $e) {
    writeLog("Error in reminder process: " . $e->getMessage());
    writeLog("Stack trace: " . $e->getTraceAsString());
} 