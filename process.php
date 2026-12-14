
<?php

include "database.php";

$name = $_POST["full_name"];
$reg = $_POST["registration_number"];
$email = $_POST["email"];
$phone = $_POST["phone"];
$gender = $_POST["gender"];
$department = $_POST["department"];
$category = $_POST["category"];
$experience = $_POST["experience"];
$bio = $_POST["biography"];

if (
    $name == "" || $reg == "" || $email == "" ||
    $phone == "" || $gender == "" || $department == "" ||
    $category == "" || $experience == ""
) {
    die("Please fill in all required fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

$sql = "INSERT INTO models
(full_name, registration_number, email, phone, gender,
department, modelling_categories, experience, biography)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssssss",
    $name, $reg, $email, $phone, $gender,
    $department, $category, $experience, $bio
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?status=success");
    exit();
} else {
    die("Registration failed: " . mysqli_stmt_error($stmt));
}

?>
