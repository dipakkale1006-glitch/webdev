<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Practical 9 - PHP Welcome & Time</title>
</head>
<body>
    <h2>PHP Welcome Script</h2>
    <?php
        echo "<h3>Welcome to the Web Development Lab!</h3>";
        
        // Set the default timezone
        date_default_timezone_set('Asia/Kolkata');
        
        $currentDate = date("l, d F Y");
        $currentTime = date("h:i:s A");
        
        echo "<p><strong>Current Date:</strong> " . $currentDate . "</p>";
        echo "<p><strong>Current Time:</strong> " . $currentTime . "</p>";
    ?>
</body>
</html>
