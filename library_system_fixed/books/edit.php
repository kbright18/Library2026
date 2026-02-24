<?php
session_start();
include("../config/db.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}


$id = $_GET['id'];
$book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE serial_num='$id'"));

if (!$book) {
    header("Location: list.php");
    exit();
}

if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);

    $update = mysqli_query($conn, "UPDATE books SET name='$name', author='$author', quantity='$quantity' WHERE serial_num='$id'");
    
    if ($update) {
        $_SESSION['success'] = "Book updated successfully!";
        header("Location: list.php");
        exit();
    } else {
        $error = "Failed to update book. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <a href="list.php" class="back-button">← Back to Books</a>
    
    <h2>📝 Edit Book</h2>
    <p class="welcome-text">Update book information</p>

    <?php if (isset($error)) { ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php } ?>

    <form method="POST" id="editForm" onsubmit="return validateForm('editForm')">
        <div class="form-group">
            <label for="serial_num">Serial Number</label>
            <input type="text" value="<?= htmlspecialchars($book['serial_num']) ?>" disabled style="background: #f3f4f6;">
            <small style="color: #6b7280;">Serial number cannot be changed</small>
        </div>

        <div class="form-group">
            <label for="name">Book Title *</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($book['name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="author">Author *</label>
            <input type="text" name="author" id="author" value="<?= htmlspecialchars($book['author']) ?>" required>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity *</label>
            <input type="number" name="quantity" id="quantity" value="<?= $book['quantity'] ?>" min="0" required>
        </div>

        <div class="flex gap-10">
            <button type="submit" name="update" class="btn btn-primary">✓ Update Book</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="../assets/script.js"></script>
</body>
</html>
