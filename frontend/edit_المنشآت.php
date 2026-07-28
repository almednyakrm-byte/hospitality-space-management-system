**edit_المنشآت.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Validate id
if (empty($id)) {
    header('Location: list_المنشآت.php');
    exit;
}

// Fetch existing record details via GET
$url = '../backend/المنشآت.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if (!isset($data['id'])) {
    header('Location: list_المنشآت.php');
    exit;
}

// Set page title
$page_title = 'تعديل المنشآت';

// Include header
include 'header.php';
?>

<!-- Page content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <h1 class="text-3xl font-bold text-slate-900 mb-4"><?= $page_title ?></h1>

    <!-- Form -->
    <form id="edit-form" class="bg-white rounded-lg shadow-md p-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-900 mb-2">اسم المنشأة</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-slate-100 rounded-lg border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500" value="<?= $data['name'] ?>">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-slate-900 mb-2">وصف المنشأة</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-slate-100 rounded-lg border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500" rows="4"><?= $data['description'] ?></textarea>
            </div>
        </div>

        <!-- Submit button -->
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">حفظ</button>
    </form>
</div>

<!-- JavaScript -->
<script>
    // Fetch existing record details via GET
    fetch('../backend/المنشآت.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
        })
        .catch(error => console.error(error));

    // Submit form via AJAX PUT request
    document.getElementById('edit-form').addEventListener('submit', event => {
        event.preventDefault();

        const formData = new FormData(event.target);
        const id = <?= $id ?>;

        fetch('../backend/المنشآت.php', {
            method: 'PUT',
            body: formData,
            headers: {
                'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?>',
            },
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_المنشآت.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<!-- Include footer -->
<?php include 'footer.php'; ?>


**header.php**

<?php
// Include CSRF token
include 'csrf.php';
?>

<!-- Header content -->
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <!-- Header content -->
    <header class="bg-slate-900 text-white p-4">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">المنشآت</a>
            <ul class="flex items-center space-x-4">
                <li><a href="list_المنشآت.php" class="text-sm font-medium">قائمة المنشآت</a></li>
                <li><a href="add_المنشآت.php" class="text-sm font-medium">إضافة منشأة</a></li>
                <li><a href="logout.php" class="text-sm font-medium">تسجيل خروج</a></li>
            </ul>
        </nav>
    </header>


**footer.php**

<!-- Footer content -->
<footer class="bg-slate-900 text-white p-4">
    <div class="container mx-auto text-center">
        <p>&copy; <?= date('Y') ?> المنشآت</p>
    </div>
</footer>


**csrf.php**

<?php
// Generate CSRF token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>


**backend/المنشآت.php**

<?php
// Check if id exists
if (empty($_GET['id'])) {
    http_response_code(404);
    exit;
}

// Validate id
$id = $_GET['id'];
if (!is_numeric($id)) {
    http_response_code(404);
    exit;
}

// Fetch existing record details
$data = array();
// Replace with your database query
$data = array(
    'id' => $id,
    'name' => 'اسم المنشأة',
    'description' => 'وصف المنشأة',
);

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($data);
exit;
?>


**backend/edit_المنشآت.php**

<?php
// Check if id exists
if (empty($_GET['id'])) {
    http_response_code(404);
    exit;
}

// Validate id
$id = $_GET['id'];
if (!is_numeric($id)) {
    http_response_code(404);
    exit;
}

// Validate CSRF token
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    http_response_code(403);
    exit;
}

// Update existing record
// Replace with your database query
$data = array(
    'id' => $id,
    'name' => $_POST['name'],
    'description' => $_POST['description'],
);

// Return success message as JSON
header('Content-Type: application/json');
echo json_encode(array('success' => true));
exit;
?>