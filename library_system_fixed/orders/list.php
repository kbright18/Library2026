<?php
session_start();
include("../config/db.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Get orders with return status and student information
$query = "SELECT 
            orders.*, 
            books.name AS book_name, 
            users.name AS user_name,
            students.name AS student_name,
            students.department AS student_dept,
            returns.id AS return_id,
            returns.actual_date AS return_date,
            returns.comments AS return_comments,
            CASE 
                WHEN returns.id IS NOT NULL THEN 'Returned'
                ELSE 'Pending'
            END AS status
          FROM orders
          JOIN books ON orders.book_id = books.serial_num
          JOIN users ON orders.user_id = users.matricule
          JOIN students ON orders.student_id = students.matricule
          LEFT JOIN returns ON orders.id = returns.order_id
          ORDER BY orders.order_date DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <a href="../dashboard.php" class="back-button">← Back to Dashboard</a>
    
    <div class="page-header">
        <div>
            <h2>📋 Borrowed Books</h2>
            <p class="welcome-text">Track all book borrowing orders and their status</p>
        </div>
        <a href="add.php" class="add-button">
            ➕ New Order
        </a>
    </div>

    <?php if (isset($_SESSION['success'])) { ?>
        <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php } ?>

    <div class="table-container">
        <table id="ordersTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Student</th>
                    <th>Book Title</th>
                    <th>Librarian</th>
                    <th>Order Date</th>
                    <th>Expected Return</th>
                    <th>Status</th>
                    <th>Actual Return</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { 
                        // Calculate if overdue
                        $is_overdue = false;
                        if ($row['status'] == 'Pending' && strtotime($row['initial_date']) < strtotime('today')) {
                            $is_overdue = true;
                        }
                ?>
                <tr <?= $is_overdue ? 'style="background-color: #fff5f5;"' : '' ?>>
                    <td><strong>#<?= $row['id'] ?></strong></td>
                    <td>
                        <strong><?= htmlspecialchars($row['student_name']) ?></strong><br>
                        <small style="color: #6b7280;"><?= htmlspecialchars($row['student_dept']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($row['book_name']) ?></td>
                    <td><?= htmlspecialchars($row['user_name']) ?></td>
                    <td><?= date('M d, Y', strtotime($row['order_date'])) ?><br>
                        <small style="color: #6b7280;"><?= date('H:i', strtotime($row['order_date'])) ?></small>
                    </td>
                    <td>
                        <?= date('M d, Y', strtotime($row['initial_date'])) ?>
                        <?php if ($is_overdue) { ?>
                            <br><span class="badge badge-danger">⚠️ Overdue</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($row['status'] == 'Returned') { ?>
                            <span class="badge badge-success">✓ Returned</span>
                        <?php } elseif ($is_overdue) { ?>
                            <span class="badge badge-danger">⏰ Overdue</span>
                        <?php } else { ?>
                            <span class="badge badge-warning">⏳ Pending</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php 
                        if ($row['return_date']) {
                            echo date('M d, Y', strtotime($row['return_date']));
                            if ($row['return_comments']) {
                                echo '<br><small style="color: #6b7280;" title="' . htmlspecialchars($row['return_comments']) . '">💬 Has comments</small>';
                            }
                        } else {
                            echo '<span class="badge badge-info">Not yet</span>';
                        }
                        ?>
                    </td>
                    <td class="actions">
                        <?php if ($row['status'] == 'Pending') { ?>
                            <a href="../returns/add.php?order_id=<?= $row['id'] ?>" class="action-link">Process Return</a>
                        <?php } else { ?>
                            <a href="../returns/list.php#return-<?= $row['return_id'] ?>" class="action-link">View Details</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                ?>
                <tr>
                    <td colspan="9">
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <p class="empty-state-text">No orders found</p>
                            <p>Start by creating a new order</p>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <?php if (mysqli_num_rows($result) > 0) { ?>
    <div style="margin-top: 20px; padding: 15px; background: #f9fafb; border-radius: 8px; border-left: 4px solid #4f46e5;">
        <h3 style="margin-top: 0; font-size: 1.1rem;">📊 Order Statistics</h3>
        <?php 
        mysqli_data_seek($result, 0); // Reset result pointer
        $total_orders = 0;
        $pending_orders = 0;
        $returned_orders = 0;
        $overdue_orders = 0;
        
        while ($row = mysqli_fetch_assoc($result)) {
            $total_orders++;
            if ($row['status'] == 'Returned') {
                $returned_orders++;
            } else {
                $pending_orders++;
                if (strtotime($row['initial_date']) < strtotime('today')) {
                    $overdue_orders++;
                }
            }
        }
        ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 10px;">
            <div>
                <div style="font-size: 0.875rem; color: #6b7280;">Total Orders</div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #4f46e5;"><?= $total_orders ?></div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #6b7280;">Pending</div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #f59e0b;"><?= $pending_orders ?></div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #6b7280;">Returned</div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #10b981;"><?= $returned_orders ?></div>
            </div>
            <?php if ($overdue_orders > 0) { ?>
            <div>
                <div style="font-size: 0.875rem; color: #6b7280;">Overdue</div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #ef4444;"><?= $overdue_orders ?></div>
            </div>
            <?php } ?>
        </div>
    </div>
    <?php } ?>
</div>

<script src="../assets/script.js"></script>
</body>
</html>