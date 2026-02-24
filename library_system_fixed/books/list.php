<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");
$result = mysqli_query($conn, "SELECT * FROM books ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <a href="../dashboard.php" class="back-button">← Back to Dashboard</a>
    
    <div class="page-header">
        <div>
            <h2>📖 Books Collection</h2>
            <p class="welcome-text">Manage your library's book inventory</p>
        </div>
        <a href="add.php" class="add-button">
            ➕ Add New Book
        </a>
    </div>

    <?php if (isset($_SESSION['success'])) { ?>
        <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php } ?>

    <div class="table-container">
        <table id="booksTable">
            <thead>
                <tr>
                    <th>Serial Number</th>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Available Copies</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { 
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($row['serial_num']) ?></strong></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['author']) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td>
                        <?php if ($row['quantity'] > 5) { ?>
                            <span class="badge badge-success">In Stock</span>
                        <?php } elseif ($row['quantity'] > 0) { ?>
                            <span class="badge badge-warning">Low Stock</span>
                        <?php } else { ?>
                            <span class="badge badge-danger">Out of Stock</span>
                        <?php } ?>
                    </td>
                    <td class="actions">
                        <a href="edit.php?id=<?= $row['serial_num'] ?>" class="action-link">Edit</a>
                        <a href="delete.php?id=<?= $row['serial_num'] ?>" onclick="return confirmDelete()" class="action-link danger">Delete</a>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                ?>
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-state-icon">📚</div>
                            <p class="empty-state-text">No books in the collection</p>
                            <p>Add your first book to get started</p>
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
