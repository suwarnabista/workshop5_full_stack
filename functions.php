<?php

function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(',', $string);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $record = $name . " | " . $email . " | " . implode(',', $skillsArray) . PHP_EOL;
    file_put_contents('students.txt', $record, FILE_APPEND);
}

function uploadPortfolioFile($file) {
    if ($file['error'] !== 0) {
        throw new Exception("File upload error");
    }

    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    $maxSize = 2 * 1024 * 1024;

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed)) {
        throw new Exception("Invalid file type");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File size exceeds 2MB");
    }

    if (!is_dir('uploads')) {
        mkdir('uploads');
    }

    $newName = uniqid('portfolio_') . '.' . $extension;

    if (!move_uploaded_file($file['tmp_name'], 'uploads/' . $newName)) {
        throw new Exception("Failed to upload file");
    }

    return $newName;
}
