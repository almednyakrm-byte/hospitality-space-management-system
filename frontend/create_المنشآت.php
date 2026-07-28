**create_المنشآت.php**

<?php
// Session validation
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'navigation.php';

// Form data
$data = array(
    'name' => '',
    'description' => '',
    'address' => '',
    'phone' => '',
    'email' => '',
);

// Form validation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data['name'] = $_POST['name'];
    $data['description'] = $_POST['description'];
    $data['address'] = $_POST['address'];
    $data['phone'] = $_POST['phone'];
    $data['email'] = $_POST['email'];

    // AJAX request to create new record
    $ajax_url = '../backend/المنشآت.php';
    $ajax_data = array(
        'action' => 'create',
        'data' => $data,
    );

    $ajax_response = json_decode(send_ajax_request($ajax_url, $ajax_data), true);

    if ($ajax_response['success']) {
        header('Location: list_المنشآت.php');
        exit;
    } else {
        $error_message = $ajax_response['message'];
    }
}

// Send AJAX request function
function send_ajax_request($url, $data) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

?>

<!-- Create new record form -->
<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h2 class="text-2xl font-bold text-slate-900 mb-4">Create New المنشآت</h2>
    <form id="create-form" method="post" class="space-y-6">
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-900">Name</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-white border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter name">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-white border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter description"></textarea>
            </div>
            <div>
                <label for="address" class="block text-sm font-medium text-slate-900">Address</label>
                <input type="text" id="address" name="address" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-white border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter address">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-900">Phone</label>
                <input type="text" id="phone" name="phone" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-white border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter phone">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-900">Email</label>
                <input type="email" id="email" name="email" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-white border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter email">
            </div>
        </div>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Create</button>
    </form>
    <?php if (isset($error_message)) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md">
            <?= $error_message ?>
        </div>
    <?php endif; ?>
</div>

<!-- JavaScript to handle form submission -->
<script>
    document.getElementById('create-form').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '../backend/المنشآت.php', true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                window.location.href = 'list_المنشآت.php';
            } else {
                console.error(xhr.responseText);
            }
        };
        xhr.send(formData);
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>


**backend/المنشآت.php**

<?php
// Database connection
require_once 'db.php';

// Check if form data is submitted
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    $data = $_POST['data'];

    // Validate form data
    if (empty($data['name']) || empty($data['description']) || empty($data['address']) || empty($data['phone']) || empty($data['email'])) {
        $response = array(
            'success' => false,
            'message' => 'Please fill in all required fields.',
        );
    } else {
        // Insert new record into database
        $query = "INSERT INTO المنشآت (name, description, address, phone, email) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute(array($data['name'], $data['description'], $data['address'], $data['phone'], $data['email']));
        $response = array(
            'success' => true,
            'message' => 'New record created successfully.',
        );
    }

    // Output response in JSON format
    echo json_encode($response);
}
?>