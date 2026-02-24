<?php
session_start();
include("../config/db.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['add'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $initial_date = mysqli_real_escape_string($conn, $_POST['initial_date']);
    
    // Check if book is available
    $check_book = mysqli_query($conn, "SELECT quantity FROM books WHERE serial_num='$book_id'");
    $book_data = mysqli_fetch_assoc($check_book);
    
    if ($book_data && $book_data['quantity'] > 0) {
        // Insert order with all required fields
        $insert = mysqli_query($conn, "INSERT INTO orders (student_id, book_id, user_id, initial_date, order_date) 
                                        VALUES ('$student_id', '$book_id', '$user_id', '$initial_date', NOW())");
        
        if ($insert) {
            // Update book quantity
            mysqli_query($conn, "UPDATE books SET quantity = quantity - 1 WHERE serial_num='$book_id'");
            $_SESSION['success'] = "Order created successfully! Book has been borrowed.";
            header("Location: list.php");
            exit();
        } else {
            $error = "Failed to create order. Error: " . mysqli_error($conn);
        }
    } else {
        $error = "This book is currently out of stock!";
    }
}

// Get available books
$books = mysqli_query($conn, "SELECT * FROM books WHERE quantity > 0 ORDER BY name ASC");

// Get all students
$students = mysqli_query($conn, "SELECT * FROM students ORDER BY name ASC");

// Get all users (librarians)
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Order</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <a href="list.php" class="back-button">← Back to Orders</a>
    
    <h2>📋 Create New Order</h2>
    <p class="welcome-text">Fill in the details to borrow a book</p>

    <?php if (isset($error)) { ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php } ?>

    <?php if (mysqli_num_rows($books) == 0) { ?>
        <div class="alert alert-warning">
            ⚠️ No books are currently available for borrowing. All books are out of stock.
        </div>
    <?php } ?>

    <?php if (mysqli_num_rows($students) == 0) { ?>
        <div class="alert alert-warning">
            ⚠️ No students found in the system. Please add students first.
        </div>
    <?php } ?>

    <form method="POST" id="orderForm" onsubmit="return validateForm('orderForm')">
        <div class="form-group">
            <label for="student_id">Select Student *</label>
            <select name="student_id" id="student_id" required>
                <option value="">-- Choose a student --</option>
                <?php 
                mysqli_data_seek($students, 0); // Reset pointer
                while ($s = mysqli_fetch_assoc($students)) { 
                ?>
                    <option value="<?= $s['matricule'] ?>">
                        <?= htmlspecialchars($s['name']) ?> (<?= $s['matricule'] ?>) - <?= htmlspecialchars($s['department']) ?>
                    </option>
                <?php } ?>
            </select>
            <small style="color: #6b7280; font-size: 0.875rem;">Select the student borrowing the book</small>
        </div>

        <div class="form-group">
            <label for="book_id">Select Book *</label>
            <select name="book_id" id="book_id" required>
                <option value="">-- Choose a book --</option>
                <?php 
                mysqli_data_seek($books, 0); // Reset pointer
                while ($b = mysqli_fetch_assoc($books)) { 
                ?>
                    <option value="<?= $b['serial_num'] ?>">
                        <?= htmlspecialchars($b['name']) ?> by <?= htmlspecialchars($b['author']) ?> 
                        (Available: <?= $b['quantity'] ?> copies)
                    </option>
                <?php } ?>
            </select>
            <small style="color: #6b7280; font-size: 0.875rem;">Only books with available stock are shown</small>
        </div>

        <div class="form-group">
            <label for="initial_date">Expected Return Date *</label>
            <input type="date" name="initial_date" id="initial_date" 
                   min="<?= date('Y-m-d', strtotime('+1 day')) ?>" 
                   value="<?= date('Y-m-d', strtotime('+14 days')) ?>" 
                   required>
            <small style="color: #6b7280; font-size: 0.875rem;">Default is 14 days from today</small>
        </div>

        <div class="form-group">
            <label for="user_id">Librarian Processing Order *</label>
            <select name="user_id" id="user_id" required>
                <option value="">-- Select librarian --</option>
                <?php 
                mysqli_data_seek($users, 0); // Reset pointer
                while ($u = mysqli_fetch_assoc($users)) { 
                ?>
                    <option value="<?= $u['matricule'] ?>" 
                            <?= ($u['matricule'] == $_SESSION['user_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($u['name']) ?> (<?= $u['matricule'] ?>)
                    </option>
                <?php } ?>
            </select>
            <small style="color: #6b7280; font-size: 0.875rem;">Your account is pre-selected</small>
        </div>

        <div class="flex gap-10">
            <button type="submit" name="add" class="btn btn-primary" 
                    <?= (mysqli_num_rows($books) == 0 || mysqli_num_rows($students) == 0) ? 'disabled' : '' ?>>
                ✓ Create Order
            </button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="../assets/script.js"></script>
</body>
</html>