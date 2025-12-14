<?php
require 'header.php';

if (file_exists('students.txt')) {
    echo "<h2>Student List</h2>";
    $lines = file('students.txt');

    foreach ($lines as $line) {
        list($name, $email, $skills) = explode('|', $line);

        echo "<p>";
        echo "<strong>Name:</strong> " . htmlspecialchars($name) . "<br>";
        echo "<strong>Email:</strong> " . htmlspecialchars($email) . "<br>";
        echo "<strong>Skills:</strong> " . implode(', ', explode(',', $skills));
        echo "</p><hr>";
    }
} else {
    echo "<p>No students found.</p>";
}

require 'footer.php';
?>
