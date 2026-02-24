<?php
session_start();
include("../config/db.php");

if (isset($_POST['login'])) {
    $matricule = mysqli_real_escape_string($conn, $_POST['matricule']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE matricule='$matricule' AND password='$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        $_SESSION['user'] = $user['name'];
        $_SESSION['user_id'] = $user['matricule'];
        header("Location: ../dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library Management</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="login-container">
    <div class="text-center mb-20">
        <span style="font-size: 4rem;"></span>
        <h2>Library Management System</h2>
        <p class="welcome-text">Please sign in to continue</p>
    </div>

    <?php if (isset($error)) { ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php } ?>

    <form method="POST" id="loginForm">
        <div class="form-group">
            <label for="matricule">Matricule/ID</label>
            <input type="text" name="matricule" id="matricule" placeholder="Enter your matricule" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">
            🔐 Sign In
        </button>
    </form>

    <p class="text-center mt-20" style="color: #6b7280; font-size: 0.875rem;">
        Library Management System v2.0
    </p>
</div>

<script src="../assets/script.js"></script>
</body>
</html>
