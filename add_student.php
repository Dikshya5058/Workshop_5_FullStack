<?php
include 'header.php';
require 'functions.php';
?>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    Skills: <input type="text" name="skills" placeholder="HTML, PHP, CSS"><br><br>
    <button type="submit" name="btn">Add Student</button>
</form>

<?php
if (isset($_POST['btn'])) {
    try {
        if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['skills'])) {
            throw new Exception("All fields are required");
        }

        $name = formatName($_POST['name']);
        $email = $_POST['email'];

        if (!validateEmail($email)) {
            throw new Exception("Invalid email");
        }

        $skillsArray = cleanSkills($_POST['skills']);

        saveStudent($name, $email, $skillsArray);

        echo "<p style='color:green'>Student added successfully</p>";

    } catch (Exception $e) {
        echo "<p style='color:red'>Error: {$e->getMessage()}</p>";
    }
}
?>

<?php include 'footer.php'; ?>
