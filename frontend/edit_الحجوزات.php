**edit_الحجوزات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/الحجوزات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit الحجوزات';
$mod_slug = 'الحجوزات';

// Include header and navigation
include 'header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <h1 class="text-3xl font-bold text-slate-900 mb-4"><?= $page_title ?></h1>

    <form id="edit-form" class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="title" class="block text-sm font-medium text-slate-900">Title:</label>
                <input type="text" id="title" name="title" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" value="<?= $data['title'] ?>">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-slate-900">Description:</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"><?= $data['description'] ?></textarea>
            </div>
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Update</button>
    </form>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/الحجوزات.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('title').value = data.title;
            document.getElementById('description').value = data.description;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', event => {
        event.preventDefault();

        // Get form data
        const formData = new FormData(event.target);

        // Send AJAX PUT request
        fetch('../backend/الحجوزات.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                // Redirect to list page
                window.location.href = 'list_<?= $mod_slug ?>.php';
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/الحجوزات.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    exit;
}

// Get ID
$id = $_GET['id'];

// Fetch existing record details
$data = array(
    'title' => 'Example Title',
    'description' => 'Example Description'
);

// Return JSON data
header('Content-Type: application/json');
echo json_encode($data);

// Update record (PUT request)
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Get form data
    $formData = $_POST;

    // Update record in database
    // ...

    // Return JSON success message
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record updated successfully.'));
}
?>


Note: This code assumes that you have a `header.php` and `footer.php` file that includes the header and footer HTML respectively. You will need to create these files and modify the code to match your specific requirements. Additionally, you will need to update the `backend/الحجوزات.php` file to connect to your database and update the record accordingly.