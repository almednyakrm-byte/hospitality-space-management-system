<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating success
    echo json_encode(['status' => 'success', 'message' => 'User is already logged in']);
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are present in the request
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        // If the fields are missing, return an error response
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit;
    }

    // Sanitize the input fields to prevent SQL injection
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Prepare the SQL query to select the user's password
    $stmt = $db->prepare('SELECT password FROM users WHERE username = :username');
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    // Fetch the user's password from the database
    $row = $stmt->fetch();

    // If the user is found, verify the password
    if ($row && password_verify($password, $row['password'])) {
        // If the password is correct, update the session with the user's ID
        $_SESSION['user_id'] = $row['id'];
        // Return a JSON response indicating success
        echo json_encode(['status' => 'success', 'message' => 'Logged in successfully']);
    } else {
        // If the password is incorrect, return an error response
        echo json_encode(['status' => 'error', 'message' => 'Invalid username or password']);
    }
    exit;
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are present in the request
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password'])) {
        // If the fields are missing, return an error response
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit;
    }

    // Sanitize the input fields to prevent SQL injection
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Prepare the SQL query to insert the new user
    $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', password_hash($password, PASSWORD_DEFAULT));
    $stmt->execute();

    // If the user is created successfully, return a JSON response indicating success
    echo json_encode(['status' => 'success', 'message' => 'User created successfully']);
    exit;
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log out the user
    session_destroy();
    // Return a JSON response indicating success
    echo json_encode(['status' => 'success', 'message' => 'Logged out successfully']);
    exit;
}

// Handle the GET request to check the session status
if (isset($_GET['action']) && $_GET['action'] == 'check_session') {
    // If the user is logged in, return a JSON response indicating success
    if (isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'success', 'message' => 'User is logged in']);
    } else {
        // If the user is not logged in, return a JSON response indicating failure
        echo json_encode(['status' => 'error', 'message' => 'User is not logged in']);
    }
    exit;
}