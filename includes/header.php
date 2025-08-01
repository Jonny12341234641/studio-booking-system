<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Booking</title>
    <!-- This links to the Bootstrap CSS for the navbar -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- This links to your custom CSS file -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="site-header">
    <?php 
    // We need to start the session here to check if the user is logged in for the navbar
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    include 'navbar.php'; 
    ?>
</header>

<main>