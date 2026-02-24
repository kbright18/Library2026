<?php
session_start();
include("../config/db.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}


$query = "SELECT 
            returns.*, 
            orders.book_id,
            orders.student_id AS borrower_name,
            orders.order_date,
            orders.initial_date,
            books.name AS book_name,
            books.author AS book_author
          FROM returns
          JOIN orders ON returns.order_id = orders.id
          JOIN books ON orders.book_id = books.serial_num
          ORDER BY returns.actual_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Returns</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <a href="../dashboard.php" class="back-button">← Back to Dashboard</a>
    
    <div class="page-header">
        <div>
            <h2>🔄 Returned Books</h2>
            <p class="welcome-text">View all processed book returns</p>
        </div>
        <a href="add.php" class="add-button">
            ➕ Process Return
        </a>
    </div>

    <?php if (isset($_SESSION['success'])) { ?>
        <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php } ?>

    <div class="table-container">
        <table id="returnsTable">
            <thead>
                <tr>
                    <th>Return ID</th>
                    <th>Order ID</th>
                    <th>Book Title</th>
                    <th>Borrower</th>
                    <th>Borrowed Date</th>
                    <th>Return Date</th>
                    <th>Days Borrowed</th>
                    <th>Comments</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { 
                        // Calculate days borrowed
                        $borrowed = new DateTime($row['initial_date']);
                        $returned = new DateTime($row['actual_date']);
                        $days = $borrowed->diff($returned)->days;
                ?>
                <tr id="return-<?= $row['id'] ?>">
                    <td><strong>#<?= $row['id'] ?></strong></td>
                    <td>
                        <a href="../orders/list.php" class="action-link">#<?= $row['order_id'] ?></a>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($row['book_name']) ?></strong><br>
                        <small style="color: #6b7280;">by <?= htmlspecialchars($row['book_author']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($row['borrower_name']) ?></td>
                    <td><?= date('M d, Y', strtotime($row['initial_date'])) ?></td>
                    <td><?= date('M d, Y', strtotime($row['actual_date'])) ?></td>
                    <td>
                        <span class="badge <?= $days > 14 ? 'badge-danger' : 'badge-success' ?>">
                            <?= $days ?> days
                        </span>
                    </td>
                    <td><?= htmlspecialchars($row['comments'] ?: 'No comments') ?></td>
                </tr>
                <?php 
                    }
                } else {
                ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <p class="empty-state-text">No returns found</p>
                            <p>Process a return to see records here</p>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../assets/script.js"></script>
</body>
</html>
