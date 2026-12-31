<?php

session_start();

$title = $_REQUEST['title'] ?? '';
$date = $_REQUEST['date'] ?? '';
$details = $_REQUEST['details'] ?? '';

// VALIDATION

if (empty(trim($title))) {

    $_SESSION['title_error'] = "Title must be filled up";

} elseif (strlen(trim($title)) < 2) {

    $_SESSION['title_error'] = "Title must be greater than 2 characters";

}

// CHECK VALIDATION

if (isset($_SESSION['title_error'])) {

    header('Location: ../index.php');
    exit;

}

// SUCCESS

echo "Todo submitted successfully!";

?>