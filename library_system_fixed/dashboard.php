<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h2>📚 Library Management System</h2>
    <p class="welcome-text">Welcome back, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>! What would you like to do today?</p>

    <div class="dashboard-grid">
        <a href="books/list.php" class="dashboard-card books">
            <span class="card-icon">📖</span>
            <div class="card-title">Manage Books</div>
            <p class="card-description">Add, edit, or remove books from the library collection</p>
        </a>

        <a href="orders/list.php" class="dashboard-card orders">
            <span class="card-icon">📋</span>
            <div class="card-title">Manage Orders</div>
            <p class="card-description">Track borrowed books and create new orders</p>
        </a>

        <a href="returns/list.php" class="dashboard-card returns">
            <span class="card-icon">🔄</span>
            <div class="card-title">Manage Returns</div>
            <p class="card-description">Process book returns and view return history</p>
        </a>

        <a href="auth/logout.php" class="dashboard-card logout">
            <span class="card-icon">🚪</span>
            <div class="card-title">Logout</div>
            <p class="card-description">Sign out of your account</p>
        </a>
    </div>
</div>

<script src="assets/script.js"></script>
</body>
</html>
