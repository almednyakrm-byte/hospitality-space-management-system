<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define allowed roles for each operation
$allowedRoles = [
    'GET' => ['user'],
    'POST' => ['user'],
    'PUT' => ['admin'],
    'DELETE' => ['admin']
];

// Set default HTTP response code and headers
http_response_code(200);
header('Content-Type: application/json');

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate user role
    if (!in_array($_SESSION['role'], $allowedRoles['GET'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query to select all reservations
    $stmt = $pdo->prepare('SELECT * FROM الحجوزات');
    $stmt->execute();
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Output reservations as JSON
    echo json_encode($reservations);
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate user role
    if (!in_array($_SESSION['role'], $allowedRoles['POST'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($input['name']) || !isset($input['date']) || !isset($input['time'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $name = htmlspecialchars($input['name']);
    $date = htmlspecialchars($input['date']);
    $time = htmlspecialchars($input['time']);

    // Prepare SQL query to insert new reservation
    $stmt = $pdo->prepare('INSERT INTO الحجوزات (name, date, time) VALUES (:name, :date, :time)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':time', $time);
    $stmt->execute();

    // Output success message as JSON
    echo json_encode(['message' => 'Reservation created successfully']);
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate user role
    if (!in_array($_SESSION['role'], $allowedRoles['PUT'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['date']) || !isset($input['time'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = htmlspecialchars($input['id']);
    $name = htmlspecialchars($input['name']);
    $date = htmlspecialchars($input['date']);
    $time = htmlspecialchars($input['time']);

    // Prepare SQL query to update existing reservation
    $stmt = $pdo->prepare('UPDATE الحجوزات SET name = :name, date = :date, time = :time WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':time', $time);
    $stmt->execute();

    // Output success message as JSON
    echo json_encode(['message' => 'Reservation updated successfully']);
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate user role
    if (!in_array($_SESSION['role'], $allowedRoles['DELETE'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = htmlspecialchars($input['id']);

    // Prepare SQL query to delete existing reservation
    $stmt = $pdo->prepare('DELETE FROM الحجوزات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Output success message as JSON
    echo json_encode(['message' => 'Reservation deleted successfully']);
}