<?php

// File paths
define('TASKS_FILE', __DIR__ . '/tasks.txt');
define('SUBSCRIBERS_FILE', __DIR__ . '/subscribers.txt');
define('PENDING_SUBSCRIPTIONS_FILE', __DIR__ . '/pending_subscription.txt');
define('UNSUBSCRIBED_USERS_FILE', __DIR__ . '/unsubscribed_users.txt');
define('YOUTUBE_CHANNEL_URL', 'https://www.youtube.com/@SkillUpWithPranav');

// Load configuration
require_once __DIR__ . '/config.php';

// Load Composer's autoloader
require __DIR__ . '/vendor/autoload.php';

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Helper function to send email using PHPMailer
function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);
    
    try {
        // Enable debug output
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->Debugoutput = function($str, $level) {
            error_log("PHPMailer Debug: $str");
        };
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;

        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
        error_log("Email sent successfully to: $to");
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed to $to. Error: " . $e->getMessage());
        error_log("SMTP Debug Info: " . $mail->ErrorInfo);
        return false;
    }
}

// Helper function to read file contents as array
function readFileAsArray($file) {
    if (!file_exists($file)) {
        return [];
    }
    $content = file_get_contents($file);
    return $content ? explode("\n", trim($content)) : [];
}

// Helper function to write array to file
function writeArrayToFile($file, $array) {
    file_put_contents($file, implode("\n", array_filter($array)));
}

// Helper function to generate a unique task ID
function generateTaskId() {
    return uniqid('task_');
}

// Helper function to generate a 6-digit verification code
function generateVerificationCode() {
    return str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

function addTask($task_name) {
    $task_name = trim($task_name);
    if (empty($task_name)) {
        return false;
    }
    
    $tasks = getAllTasks();
    
    // Check for duplicate tasks
    foreach ($tasks as $task) {
        if (strtolower($task['name']) === strtolower($task_name)) {
            return false;
        }
    }
    
    $task = [
        'id' => generateTaskId(),
        'name' => $task_name,
        'completed' => false
    ];
    
    $tasks[] = $task;
    writeArrayToFile(TASKS_FILE, array_map('json_encode', $tasks));
    return true;
}

function getAllTasks() {
    $tasks = readFileAsArray(TASKS_FILE);
    return array_map(function($task) {
        return json_decode($task, true);
    }, $tasks);
}

function markTaskAsCompleted($task_id, $is_completed) {
    $tasks = getAllTasks();
    foreach ($tasks as &$task) {
        if ($task['id'] === $task_id) {
            $task['completed'] = $is_completed;
            break;
        }
    }
    writeArrayToFile(TASKS_FILE, array_map('json_encode', $tasks));
}

function deleteTask($task_id) {
    $tasks = getAllTasks();
    $tasks = array_filter($tasks, function($task) use ($task_id) {
        return $task['id'] !== $task_id;
    });
    writeArrayToFile(TASKS_FILE, array_map('json_encode', $tasks));
}

function subscribeEmail($email) {
    $email = trim($email);
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email format");
    }
    
    // Check if already subscribed
    $subscribers = readFileAsArray(SUBSCRIBERS_FILE);
    if (in_array($email, $subscribers)) {
        throw new Exception("Email already subscribed");
    }
    
    // Check if there's a pending subscription
    $pendingSubscriptions = readFileAsArray(PENDING_SUBSCRIPTIONS_FILE);
    foreach ($pendingSubscriptions as $subscription) {
        $data = json_decode($subscription, true);
        if ($data && $data['email'] === $email) {
            // Check if the pending subscription is older than 24 hours
            if (time() - $data['timestamp'] > 86400) {
                // Remove old pending subscription
                $pendingSubscriptions = array_filter($pendingSubscriptions, function($sub) use ($email) {
                    $data = json_decode($sub, true);
                    return $data && $data['email'] !== $email;
                });
                writeArrayToFile(PENDING_SUBSCRIPTIONS_FILE, $pendingSubscriptions);
            } else {
                throw new Exception("Email verification pending. Please check your inbox.");
            }
        }
    }
    
    // Generate verification code
    $code = generateVerificationCode();
    
    // Store pending subscription
    $pendingSubscriptions[] = json_encode([
        'email' => $email,
        'code' => $code,
        'timestamp' => time()
    ]);
    writeArrayToFile(PENDING_SUBSCRIPTIONS_FILE, $pendingSubscriptions);
    
    // Send verification email
    $verificationLink = "http://localhost/reminder/src/verify.php?email=" . urlencode($email) . "&code=" . $code;
    $subject = "Verify subscription to Task Planner";
    $message = "
    <html>
    <body>
        <p>Click the link below to verify your subscription to Task Planner:</p>
        <p><a id='verification-link' href='{$verificationLink}'>Verify Subscription</a></p>
    </body>
    </html>";
    
    if (!sendEmail($email, $subject, $message)) {
        // Remove the pending subscription if email sending fails
        writeArrayToFile(PENDING_SUBSCRIPTIONS_FILE, array_diff($pendingSubscriptions, [end($pendingSubscriptions)]));
        throw new Exception("Failed to send verification email. Please check your email address and try again later.");
    }
    
    return true;
}

function verifySubscription($email, $code) {
    $pendingSubscriptions = readFileAsArray(PENDING_SUBSCRIPTIONS_FILE);
    $verified = false;
    $remainingSubscriptions = [];
    
    foreach ($pendingSubscriptions as $subscription) {
        $data = json_decode($subscription, true);
        if ($data && $data['email'] === $email && $data['code'] === $code) {
            // Add to verified subscribers
            $subscribers = readFileAsArray(SUBSCRIBERS_FILE);
            $subscribers[] = $email;
            writeArrayToFile(SUBSCRIBERS_FILE, $subscribers);
            $verified = true;
            
            // Send YouTube channel subscription reminder
            $message = "
            <html>
            <body>
                <h2>Welcome to Task Planner!</h2>
                <p>Thank you for verifying your email subscription.</p>
                <p>Don't forget to subscribe to our YouTube channel for more tips and tutorials:</p>
                <p><a href='" . YOUTUBE_CHANNEL_URL . "'>Subscribe to SkillUpWithPranav</a></p>
            </body>
            </html>";
            
            sendEmail($email, "Welcome to Task Planner - Subscribe to our YouTube Channel", $message);
        } else {
            $remainingSubscriptions[] = $subscription;
        }
    }
    
    writeArrayToFile(PENDING_SUBSCRIPTIONS_FILE, $remainingSubscriptions);
    return $verified;
}

function unsubscribeEmail($email) {
    $subscribers = readFileAsArray(SUBSCRIBERS_FILE);
    $filteredSubscribers = array_filter($subscribers, function($subscriber) use ($email) {
        return $subscriber !== $email;
    });
    
    writeArrayToFile(SUBSCRIBERS_FILE, $filteredSubscribers);
    
    // Add to unsubscribed users list with current timestamp
    $unsubscribedUsers = readFileAsArray(UNSUBSCRIBED_USERS_FILE);
    $unsubscribedUsers = array_filter($unsubscribedUsers, function($user) use ($email) {
        $data = json_decode($user, true);
        return $data && $data['email'] !== $email;
    });
    
    $unsubscribedUsers[] = json_encode([
        'email' => $email,
        'last_reminder' => time()
    ]);
    
    writeArrayToFile(UNSUBSCRIBED_USERS_FILE, $unsubscribedUsers);
    return true;
}

function sendSubscriptionReminders() {
    $unsubscribedUsers = readFileAsArray(UNSUBSCRIBED_USERS_FILE);
    $currentTime = time();
    $updatedUsers = [];
    
    foreach ($unsubscribedUsers as $user) {
        $data = json_decode($user, true);
        if (!$data) continue;
        
        // Check if an hour has passed since the last reminder
        if ($currentTime - $data['last_reminder'] >= 3600) {
            $email = $data['email'];
            $subscribeLink = "http://localhost/reminder/src/index.php?email=" . urlencode($email);
            
            $message = "
            <html>
            <body>
                <h2>We Miss You!</h2>
                <p>You've unsubscribed from Task Planner notifications. Would you like to resubscribe?</p>
                <p>Click the link below to resubscribe and stay updated with your tasks:</p>
                <p><a href='{$subscribeLink}'>Resubscribe to Task Planner</a></p>
                <p>Also, don't forget to subscribe to our YouTube channel for more content:</p>
                <p><a href='" . YOUTUBE_CHANNEL_URL . "'>Subscribe to SkillUpWithPranav</a></p>
            </body>
            </html>";
            
            if (sendEmail($email, "Task Planner - Resubscribe Reminder", $message)) {
                $data['last_reminder'] = $currentTime;
            }
        }
        
        $updatedUsers[] = json_encode($data);
    }
    
    writeArrayToFile(UNSUBSCRIBED_USERS_FILE, $updatedUsers);
}

function sendTaskReminders() {
    $subscribers = readFileAsArray(SUBSCRIBERS_FILE);
    $tasks = getAllTasks();
    $pendingTasks = array_filter($tasks, function($task) {
        return !$task['completed'];
    });
    
    foreach ($subscribers as $email) {
        sendTaskEmail($email, $pendingTasks);
    }
}

function sendTaskEmail($email, $pending_tasks) {
    $unsubscribeLink = "http://localhost/reminder/src/unsubscribe.php?email=" . urlencode($email);
    
    $message = "
    <html>
    <body>
        <h2>Pending Tasks Reminder</h2>
        <p>Here are the current pending tasks:</p>
        <ul>";
    
    foreach ($pending_tasks as $task) {
        $message .= "<li>" . htmlspecialchars($task['name']) . "</li>";
    }
    
    $message .= "
        </ul>
        <p><a id='unsubscribe-link' href='{$unsubscribeLink}'>Unsubscribe from notifications</a></p>
        <p>Don't forget to subscribe to our YouTube channel for more tips and tutorials:</p>
        <p><a href='" . YOUTUBE_CHANNEL_URL . "'>Subscribe to SkillUpWithPranav</a></p>
    </body>
    </html>";
    
    return sendEmail($email, "Task Planner - Pending Tasks Reminder", $message);
} 