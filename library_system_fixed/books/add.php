<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");

if (isset($_POST['add'])) {
    $serial = mysqli_real_escape_string($conn, $_POST['serial_num']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);

    // Check if serial number already exists
    $check = mysqli_query($conn, "SELECT * FROM books WHERE serial_num='$serial'");
    if (mysqli_num_rows($check) > 0) {
        $error = "A book with this serial number already exists!";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO books (serial_num, name, author, quantity) VALUES ('$serial', '$name', '$author', '$quantity')");
        
        if ($insert) {
            $_SESSION['success'] = "Book added successfully!";
            header("Location: list.php");
            exit();
        } else {
            $error = "Failed to add book. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <a href="list.php" class="back-button">← Back to Books</a>
    
    <h2>📖 Add New Book</h2>
    <p class="welcome-text">Fill in the details to add a new book to the collection</p>

    <?php if (isset($error)) { ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php } ?>

    <form method="POST" id="bookForm" onsubmit="return validateForm('bookForm')">
        <div class="form-group">
            <label for="serial_num">Serial Number *</label>
            <input type="text" name="serial_num" id="serial_num" placeholder="e.g., ISBN-12345" required>
        </div>

        <div class="form-group">
            <label for="name">Book Title *</label>
            <input type="text" name="name" id="name" placeholder="Enter book title" required>
        </div>

        <div class="form-group">
            <label for="author">Author *</label>
            <input type="text" name="author" id="author" placeholder="Enter author name" required>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity *</label>
            <input type="number" name="quantity" id="quantity" min="1" value="1" required>
        </div>

        <div class="flex gap-10">
            <button type="submit" name="add" class="btn btn-primary">✓ Add Book</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="../assets/script.js"></script>
</body>
</html>
