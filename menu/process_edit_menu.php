<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $input = $_POST;

    // Basic Validation
    if (empty($input['name'])) {
        $errors['name'] = 'Name is required';
    }
    if (empty($input['description'])) {
        $errors['description'] = 'Description is required';
    }
    if (!isset($input['price']) || !is_numeric($input['price']) || $input['price'] < 0) {
        $errors['price'] = 'Price is required and must be a positive number';
    }
    if (empty($input['id'])) {
        // Should not happen normally
        header('Location: view_menu.php');
        exit;
    }

    if ($errors) {
        $_SESSION['errors'] = $errors;
        $_SESSION['input'] = $input;
        header("Location: edit_menu.php?id=" . $input['id']);
        exit;
    }

    $id = mysqli_real_escape_string($conn, $input['id']);
    $name = mysqli_real_escape_string($conn, $input['name']);
    $description = mysqli_real_escape_string($conn, $input['description']);
    $price = $input['price'];
    $restaurantOwnerId = $_SESSION['user_id'];

    // Verify ownership before update
    $check_query = "SELECT id FROM menus WHERE id = '$id' AND restaurant_owner_id = '$restaurantOwnerId'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) === 0) {
        die("Unauthorized access or item not found.");
    }

    $query = "UPDATE menus SET name = '$name', description = '$description', price = '$price' WHERE id = '$id' AND restaurant_owner_id = '$restaurantOwnerId'";

    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Menu item updated successfully';
    } else {
        $_SESSION['errors'] = ['Failed to update menu item: ' . mysqli_error($conn)];
        header("Location: edit_menu.php?id=" . $input['id']);
        exit;
    }

    header('Location: view_menu.php');
    exit;
} else {
    header('Location: view_menu.php');
    exit;
}
?>