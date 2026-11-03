<?php
// Adds an SMS category from category_option.php. Only a submitted, non-empty name is saved
// (opening this address used to add a blank category).
include("connection.php");

$category = trim((string) ($_POST['category'] ?? ''));
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $category === '') {
    echo "<script>alert('Type a category name.');</script>";
    echo "<script>window.location=\"category_option.php\";</script>";
    exit;
}

$st = mysqli_prepare($db, 'SELECT 1 FROM sms_category WHERE category = ? LIMIT 1');
mysqli_stmt_bind_param($st, 's', $category);
mysqli_stmt_execute($st);
if (mysqli_fetch_row(mysqli_stmt_get_result($st))) {
    echo "<script>alert('The category is existing');</script>";
    echo "<script>window.location=\"category_option.php\";</script>";
    exit;
}

$st = mysqli_prepare($db, 'INSERT INTO sms_category (category) VALUES (?)');
mysqli_stmt_bind_param($st, 's', $category);
if (!mysqli_stmt_execute($st)) {
    die("Error");
}
echo "<script>alert('You successfully added a category');</script>";
echo "<script>window.location=\"index.php\";</script>";
