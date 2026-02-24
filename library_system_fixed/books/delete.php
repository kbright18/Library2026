<?php
session_start();
include("../config/db.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}


$id = $_GET['id'];

// Check if book is currently borrowed
$check = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders 
                               LEFT JOIN returns ON orders.id = returns.order_id
                               WHERE orders.book_id='$id' AND returns.id IS NULL");
$result = mysqli_fetch_assoc($check);

if ($result['count'] > 0) {
    $_SESSION['error'] = "Cannot delete this book. It has " . $result['count'] . " pending order(s).";
    header("Location: list.php");
    exit();
}

// Delete the book
$delete = mysqli_query($conn, "DELETE FROM books WHERE serial_num='$id'");

if ($delete) {
    $_SESSION['success'] = "Book deleted successfully!";
} else {
    $_SESSION['error'] = "Failed to delete book.";
}

header("Location: list.php");
exit();
?>
