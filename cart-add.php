<?php
require("includes/common.php");
session_start();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    if (!isset($_SESSION['email'])) {
        header('location: index.php?errorl=Please login first');
        exit();
    }

    $item_id = (int) $_GET['id'];
    $user_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;

    if ($user_id <= 0) {
        $email = mysqli_real_escape_string($con, $_SESSION['email']);
        $user_query = "SELECT id FROM users WHERE email_id='$email' LIMIT 1";
        $user_result = mysqli_query($con, $user_query);

        if ($user_result && mysqli_num_rows($user_result) > 0) {
            $user_row = mysqli_fetch_assoc($user_result);
            $user_id = (int) $user_row['id'];
            $_SESSION['user_id'] = $user_id;
        } else {
            header('location: index.php?errorl=Your account could not be found. Please log in again.');
            exit();
        }
    }

    $check_user_query = "SELECT id FROM users WHERE id='$user_id' LIMIT 1";
    $check_user_result = mysqli_query($con, $check_user_query);

    if (!$check_user_result || mysqli_num_rows($check_user_result) == 0) {
        header('location: index.php?errorl=Your account could not be found. Please log in again.');
        exit();
    }

    $query = "INSERT INTO users_products(user_id, item_id, status) VALUES('$user_id', '$item_id', 'Added to cart')";
    if (!mysqli_query($con, $query)) {
        header('location: products.php?error=Unable to add item to cart. Please try again.');
        exit();
    }

    header('location: products.php');
}
?>   