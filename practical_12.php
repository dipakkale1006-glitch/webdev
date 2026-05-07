<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Practical 12 - PHP Arrays</title>
</head>
<body>
    <h2>PHP Arrays</h2>

    <?php
    // 1. Indexed Array
    echo "<h3>1. Indexed Array (Fruits)</h3>";
    $fruits = array("Apple", "Banana", "Orange", "Mango", "Grapes");
    
    echo "<ul>";
    foreach($fruits as $fruit) {
        echo "<li>$fruit</li>";
    }
    echo "</ul>";

    // 2. Associative Array
    echo "<h3>2. Associative Array (Student Marks)</h3>";
    $studentMarks = array(
        "Math" => 85,
        "Science" => 92,
        "English" => 78,
        "History" => 88
    );
    
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Subject</th><th>Marks</th></tr>";
    foreach($studentMarks as $subject => $marks) {
        echo "<tr><td>$subject</td><td>$marks</td></tr>";
    }
    echo "</table>";

    // 3. Multidimensional Array
    echo "<h3>3. Multidimensional Array (Employees)</h3>";
    $employees = array (
        array("John Doe", "Manager", 75000),
        array("Jane Smith", "Developer", 60000),
        array("Alan Walker", "Designer", 55000)
    );
    
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Name</th><th>Position</th><th>Salary</th></tr>";
    for ($row = 0; $row < 3; $row++) {
        echo "<tr>";
        for ($col = 0; $col < 3; $col++) {
            echo "<td>" . $employees[$row][$col] . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    ?>
</body>
</html>
