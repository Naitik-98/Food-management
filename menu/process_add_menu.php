<?php
session_start();
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $input = $_POST;

    // Validation
    if (empty($input['name'])) {
        $errors['name'] = 'Name is required';
    }
    if (empty($input['description'])) {
        $errors['description'] = 'Description is required';
    }
    if (!isset($input['price']) || !is_numeric($input['price']) || $input['price'] < 0) {
        $errors['price'] = 'Price is required and must be a positive number';
    }

    if ($errors) {
        $_SESSION['errors'] = $errors;
        $_SESSION['input'] = $input;
        header('Location: add_menu.php');
        exit;
    }

    $name = mysqli_real_escape_string($conn, $input['name']);
    $description = mysqli_real_escape_string($conn, $input['description']);
    $price = $input['price'];
    $restaurantOwnerId = $_SESSION['user_id'];

    $query = "INSERT INTO menus (restaurant_owner_id, name, description, price) VALUES ('$restaurantOwnerId', '$name', '$description', '$price')";
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Menu item added successfully';
    } else {
        $_SESSION['errors'] = ['Failed to add menu item: ' . mysqli_error($conn)];
    }
    header('Location: view_menu.php');
    exit;
}
?>