<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Practical 11 - PHP String Manipulation</title>
</head>
<body>
    <h2>String Manipulation in PHP</h2>
    
    <form action="practical_11.php" method="POST">
        <label for="str">Enter a string:</label>
        <input type="text" id="str" name="str" required>
        <input type="submit" name="submit" value="Process">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
        $inputString = $_POST['str'];
        
        echo "<h3>Results for: \"$inputString\"</h3>";
        
        // 1. Length of string
        $length = strlen($inputString);
        echo "<p><strong>Length:</strong> " . $length . " characters</p>";
        
        // 2. Reverse string
        $reversed = strrev($inputString);
        echo "<p><strong>Reverse:</strong> " . $reversed . "</p>";
        
        // 3. Substring (first 5 characters, if string is long enough)
        if ($length >= 5) {
            $substring = substr($inputString, 0, 5);
            echo "<p><strong>Substring (first 5 chars):</strong> " . $substring . "</p>";
        } else {
            echo "<p><strong>Substring:</strong> String is too short for a 5-char substring.</p>";
        }
        
        // 4. Word count
        $wordCount = str_word_count($inputString);
        echo "<p><strong>Word Count:</strong> " . $wordCount . " words</p>";
        
        // 5. Uppercase
        echo "<p><strong>Uppercase:</strong> " . strtoupper($inputString) . "</p>";
    }
    ?>
</body>
</html>
