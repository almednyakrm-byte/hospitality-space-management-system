<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/all' => 'getAll',
    '/create' => 'create',
    '/edit/:id' => 'edit',
    '/delete/:id' => 'delete'
);

// Process route
$matches = array();
$route = $_SERVER['REQUEST_URI'];
preg_match('/\/([a-z]+)(?:\/([0-9]+))?/', $route, $matches);
$route = $matches[1];
$id = isset($matches[2]) ? $matches[2] : null;

// Call corresponding function
if (isset($routes[$route])) {
    $func = $routes[$route];
    $func($id);
} else {
    http_response_code(404);
    echo json_encode(array('error' => 'Not Found'));
}

// Functions
function getAll() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM المنشآت');
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($rows);
}

function create() {
    global $pdo;
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $description = htmlspecialchars($input['description']);
    
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        return;
    }
    
    // Insert data
    $stmt = $pdo->prepare('INSERT INTO المنشآت (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Created successfully'));
}

function edit($id) {
    global $pdo;
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $description = htmlspecialchars($input['description']);
    
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        return;
    }
    
    // Update data
    $stmt = $pdo->prepare('UPDATE المنشآت SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Updated successfully'));
}

function delete($id) {
    global $pdo;
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        return;
    }
    
    // Delete data
    $stmt = $pdo->prepare('DELETE FROM المنشآت WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Deleted successfully'));
}
?>