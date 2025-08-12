<?php
require_once 'functions.php';

$message = '';
$error = '';

if (isset($_GET['email'])) {
    $email = $_GET['email'];
    
    if (unsubscribeEmail($email)) {
        $message = "You have been successfully unsubscribed from task reminders.";
    } else {
        $error = "Failed to unsubscribe. Please try again.";
    }
} else {
    $error = "Missing email parameter.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unsubscribe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            text-align: center;
        }
        .message {
            color: green;
            margin: 10px 0;
        }
        .error {
            color: red;
            margin: 10px 0;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #4CAF50;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Unsubscribe from Task Reminders</h1>
    
    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <a href="index.php" class="back-link">Back to Task Planner</a>
</body>
</html> 