<?php
include 'header.php';
require 'functions.php';
?>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="portfolio">
    <button type="submit" name="upload">Upload</button>
</form>

<?php
if (isset($_POST['upload'])) {
    try {
        uploadPortfolioFile($_FILES['portfolio']);
        echo "<p style='color:green'>File uploaded successfully</p>";
    } catch (Exception $e) {
        echo "<p style='color:red'>Error: {$e->getMessage()}</p>";
    }
}
?>

<?php include 'footer.php'; ?>
