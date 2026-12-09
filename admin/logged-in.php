<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';


//guard
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Logged In</title>
    
    <link rel="stylesheet" href="../styles/normalize.css">
    <link rel="stylesheet" href="../styles/main.css"> 
</head>

<body>
    <header>
        <?php
            $root = '../';
            include __DIR__ . '/../includes/header.php';
        ?>
    </header>   

    <main class="login-page">
      <h2 class="welcome-h2">You are Logged In! Welcome!</h2>

      <div class="home-button">
        <a href="../index.php">Check Out Recipes!</a> 
      </div>

    </main>
    
       <script src="../scripts/main.js"></script>   

</body>
</html>
