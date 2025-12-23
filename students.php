<?php
include 'header.php';
require 'functions.php';

echo "<h2>Students List</h2>";

$file = "students.txt";

if(file_exists($file)) {
    $students = json_decode(file_get_contents($file), true);

    if($students && count($students) > 0){
        foreach($students as $student){
            echo "<h3>Name: " . formatName($student['name']) . "</h3>";
            echo "<p>Email: " . htmlspecialchars($student['email']) . "</p>";
            echo "<p>Skills:</p><ul>";
            foreach($student['skills'] as $skill){
                echo "<li>" . htmlspecialchars($skill) . "</li>";
            }
            echo "</ul><hr>";
        }
    } else {
        echo "<p>No students found.</p>";
    }
} else {
    echo "<p>Students file not found.</p>";
}

include 'footer.php';
?>
