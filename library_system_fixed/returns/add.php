<?php
session_start();
include("../config/db.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}


// Pre-select order if coming from orders page
$selected_order = isset($_GET['order_id']) ? $_GET['order_id'] : '';

if (isset($_POST['add'])) {
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $actual_date = mysqli_real_escape_string($conn, $_POST['actual_date']);
    $comments = mysqli_real_escape_string($conn, $_POST['comments']);

    // Check if this order has already been returned
    $check = mysqli_query($conn, "SELECT * FROM returns WHERE order_id='$order_id'");
    if (mysqli_num_rows($check) > 0) {
        $error = "This order has already been returned!";
    } else {
        // Insert return record
        $insert = mysqli_query($conn, "INSERT INTO returns (order_id, actual_date, comments) VALUES ('$order_id', '$actual_date', '$comments')");
        
        if ($insert) {
            // Get book info and update quantity
            $book_query = mysqli_query($conn, "SELECT book_id FROM orders WHERE id='$order_id'");
            $book = mysqli_fetch_assoc($book_query);
            mysqli_query($conn, "UPDATE books SET quantity = quantity + 1 WHERE serial_num='{$book['book_id']}'");
            
            $_SESSION['success'] = "Book returned successfully!";
            header("Location: list.php");
            exit();
        } else {
            $error = "Failed to process return. Please try again.";
        }
    }
}

// Get pending orders (orders without returns)
$orders = mysqli_query($conn, "SELECT 
                                orders.*, 
                                books.name AS book_name,
                                books.author AS book_author
                              FROM orders 
                              LEFT JOIN returns ON orders.id = returns.order_id
                              JOIN books ON orders.book_id = books.serial_num
                              WHERE returns.id IS NULL
                              ORDER BY orders.order_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process Return</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <a href="list.php" class="back-button">← Back to Returns</a>
    
    <h2>🔄 Process Book Return</h2>
    <p class="welcome-text">Complete the form to record a book return</p>

    <?php if (isset($error)) { ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php } ?>

    <?php if (mysqli_num_rows($orders) == 0) { ?>
        <div class="alert alert-info">
            No pending orders to return. All books have been returned!
            <br><br>
            <a href="../orders/list.php" class="btn btn-primary">View All Orders</a>
        </div>
    <?php } else { ?>

    <form method="POST" id="returnForm" onsubmit="return confirmReturn()">
        <div class="form-group">
            <label for="order_id">Select Order to Return *</label>
            <select name="order_id" id="order_id" required onchange="updateOrderInfo(this)">
                <option value="">-- Choose an order --</option>
                <?php while ($o = mysqli_fetch_assoc($orders)) { ?>
                    <option value="<?= $o['id'] ?>" 
                            data-book="<?= htmlspecialchars($o['book_name']) ?>"
                            data-author="<?= htmlspecialchars($o['book_author']) ?>"
                            data-borrower="<?= htmlspecialchars($o['student_id']) ?>"
                            data-date="<?= $o['initial_date'] ?>"
                            <?= ($selected_order == $o['id']) ? 'selected' : '' ?>>
                        Order #<?= $o['id'] ?> - <?= htmlspecialchars($o['book_name']) ?> (Borrowed: <?= date('M d, Y', strtotime($o['initial_date'])) ?>)
                    </option>
                <?php } ?>
            </select>
        </div>

        <div id="orderInfo" class="alert alert-info" style="display: none;">
            <strong>Order Details:</strong><br>
            <strong>Book:</strong> <span id="infoBook"></span><br>
            <strong>Author:</strong> <span id="infoAuthor"></span><br>
            <strong>Borrower:</strong> <span id="infoBorrower"></span><br>
            <strong>Borrowed Date:</strong> <span id="infoDate"></span>
        </div>

        <div class="form-group">
            <label for="actual_date">Return Date *</label>
            <input type="date" name="actual_date" id="actual_date" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group">
            <label for="comments">Comments (Optional)</label>
            <textarea name="comments" id="comments" placeholder="Add any notes about the book condition, late fees, etc."></textarea>
        </div>

        <div class="flex gap-10">
            <button type="submit" name="add" class="btn btn-success">✓ Process Return</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

    <?php } ?>
</div>

<script src="../assets/script.js"></script>
<script>
function updateOrderInfo(select) {
    const option = select.options[select.selectedIndex];
    const orderInfo = document.getElementById('orderInfo');
    
    if (option.value) {
        document.getElementById('infoBook').textContent = option.getAttribute('data-book');
        document.getElementById('infoAuthor').textContent = option.getAttribute('data-author');
        document.getElementById('infoBorrower').textContent = option.getAttribute('data-borrower');
        document.getElementById('infoDate').textContent = new Date(option.getAttribute('data-date')).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        orderInfo.style.display = 'block';
    } else {
        orderInfo.style.display = 'none';
    }
}

// Auto-trigger if order is pre-selected
window.addEventListener('DOMContentLoaded', function() {
    const orderSelect = document.getElementById('order_id');
    if (orderSelect.value) {
        updateOrderInfo(orderSelect);
    }
});
</script>
</body>
</html>
