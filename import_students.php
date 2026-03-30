<?php

require_once __DIR__ . "/includes/app.php";

require_admin();

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($requestMethod !== "POST") {
    redirect("upload.html");
}

$file = $_FILES["students_file"] ?? $_FILES["excel"] ?? null;

if (!$file || ($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    redirect("upload.html?status=error&message=" . urlencode("Select a CSV file to import."));
}

$extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

if ($extension !== "csv") {
    redirect("upload.html?status=error&message=" . urlencode("Only CSV files are supported in this setup."));
}

$handle = fopen($file["tmp_name"], "r");

if ($handle === false) {
    redirect("upload.html?status=error&message=" . urlencode("The uploaded file could not be read."));
}

$imported = 0;
$skipped = 0;
$rowNumber = 0;

while (($row = fgetcsv($handle)) !== false) {
    $rowNumber++;

    if ($rowNumber === 1 && isset($row[1]) && strtolower(trim($row[1])) === "email") {
        continue;
    }

    $name = trim($row[0] ?? "");
    $email = trim($row[1] ?? "");
    $password = trim($row[2] ?? "");
    $course = trim($row[3] ?? "");
    $year = trim($row[4] ?? "");
    $status = trim($row[5] ?? "active");

    if ($name === "" || $email === "" || $password === "" || $course === "" || $year === "") {
        $skipped++;
        continue;
    }

    $duplicateCheck = $conn->prepare("SELECT id FROM students WHERE email = ? LIMIT 1");
    $duplicateCheck->bind_param("s", $email);
    $duplicateCheck->execute();

    if ($duplicateCheck->get_result()->fetch_assoc()) {
        $skipped++;
        continue;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $insertStatement = $conn->prepare(
        "INSERT INTO students (name, email, password, status, course, year)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $insertStatement->bind_param("ssssss", $name, $email, $passwordHash, $status, $course, $year);
    $insertStatement->execute();

    $imported++;
}

fclose($handle);

$message = "Imported {$imported} students";

if ($skipped > 0) {
    $message .= " and skipped {$skipped} rows";
}

redirect("upload.html?status=success&message=" . urlencode($message . "."));
