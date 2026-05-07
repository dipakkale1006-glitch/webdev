<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Practical 10 - PHP POST Form</title>
</head>
<body>
    <h2>User Information Form (POST Method)</h2>
    
    <form action="practical_10.php" method="POST">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>
        
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>
        
        <input type="submit" name="submit" value="Submit">
    </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
        $name = htmlspecialchars($_POST['username']);
        $email = htmlspecialchars($_POST['email']);
        
        echo "<h3>Submitted Data:</h3>";
        echo "<p><strong>Username:</strong> " . $name . "</p>";
        echo "<p><strong>Email:</strong> " . $email . "</p>";
    }
    ?>
</body>
</html>
