<?php

function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    return array_map('trim', explode(',', $string));
}

function saveStudent($name, $email, $skillsArray) {
    $file = "students.txt";

    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    $students = json_decode(file_get_contents($file), true);

    $students[] = [
        "name" => $name,
        "email" => $email,
        "skills" => $skillsArray
    ];

    file_put_contents($file, json_encode($students, JSON_PRETTY_PRINT));
}

function uploadPortfolioFile($file) {
    $allowed = ['pdf', 'jpg', 'png'];
    $maxSize = 2 * 1024 * 1024;
    $uploadDir = "uploads/";

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        throw new Exception("Invalid file type");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File size exceeds 2MB");
    }

    if (!is_dir($uploadDir)) {
        throw new Exception("Upload directory not found");
    }

    $newName = "portfolio_" . time() . "." . $ext;

    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
        throw new Exception("File upload failed");
    }

    return $newName;
}
