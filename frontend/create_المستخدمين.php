**create_المستخدمين.php**

<?php
// Session validation
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <h1 class="text-3xl font-bold text-slate-900 mb-4">إضافة مستخدم جديد</h1>

    <form id="create-user-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label for="name" class="block text-slate-900 text-sm font-bold mb-2">اسم المستخدم</label>
            <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-slate-900 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label for="email" class="block text-slate-900 text-sm font-bold mb-2">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-slate-900 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label for="password" class="block text-slate-900 text-sm font-bold mb-2">كلمة المرور</label>
            <input type="password" id="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-slate-900 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label for="role" class="block text-slate-900 text-sm font-bold mb-2">دور المستخدم</label>
            <select id="role" name="role" class="shadow appearance-none border rounded w-full py-2 px-3 text-slate-900 leading-tight focus:outline-none focus:shadow-outline" required>
                <option value="">اختر دور</option>
                <option value="admin">مدير</option>
                <option value="moderator">مدير محتوى</option>
                <option value="user">مستخدم عادي</option>
            </select>
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">إضافة مستخدم</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#create-user-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/المستخدمين.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_المستخدمين.php';
                    } else {
                        alert('حدث خطأ أثناء إضافة المستخدم');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**المستخدمين.php (backend)**

<?php
// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['role'])) {
    // Connect to database
    $conn = mysqli_connect('localhost', 'username', 'password', 'database');

    // Check connection
    if (!$conn) {
        die('خطأ في الاتصال بالبيانات');
    }

    // Prepare query
    $query = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";

    // Bind parameters
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ssss', $_POST['name'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['role']);

    // Execute query
    if (mysqli_stmt_execute($stmt)) {
        echo 'success';
    } else {
        echo 'خطأ في إضافة المستخدم';
    }

    // Close connection
    mysqli_close($conn);
}
?>