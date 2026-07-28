**list_المنشآت.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المنشآت</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1f2937;
            color: #f7f7f7;
        }
        .header a {
            color: #f7f7f7;
        }
        .header a:hover {
            color: #c5cae9;
        }
        .table {
            border-collapse: collapse;
            width: 100%;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 50%;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4">
        <div class="header flex justify-between py-4">
            <a href="index.php" class="text-lg font-bold">المنشآت</a>
            <div class="flex items-center">
                <span class="text-lg font-bold"><?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="ml-4 text-lg font-bold">تسجيل خروج</a>
            </div>
        </div>
        <div class="flex justify-between py-4">
            <a href="create_المنشآت.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</a>
            <input type="search" class="search-bar" placeholder="بحث" id="search-input">
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المنشأة</th>
                    <th>العنوان</th>
                    <th>حالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Table records will be populated here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        const tableBody = document.getElementById('table-body');

        searchInput.addEventListener('input', () => {
            const searchQuery = searchInput.value.toLowerCase();
            const tableRecords = Array.from(tableBody.children);
            tableRecords.forEach((record, index) => {
                const recordText = record.textContent.toLowerCase();
                if (recordText.includes(searchQuery)) {
                    record.style.display = 'table-row';
                } else {
                    record.style.display = 'none';
                }
            });
        });

        async function fetchRecords() {
            try {
                const response = await fetch('../backend/المنشآت.php', { method: 'GET' });
                const records = await response.json();
                const tableRecords = records.map((record, index) => {
                    return `
                        <tr>
                            <td>${record.اسم_المنشأة}</td>
                            <td>${record.العنوان}</td>
                            <td>${record.حالة}</td>
                            <td>
                                <a href="edit_المنشآت.php?id=${record.id}" class="text-indigo-500 hover:text-indigo-700">تعديل</a>
                                <button class="ml-4 text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        </tr>
                    `;
                });
                tableBody.innerHTML = tableRecords.join('');
            } catch (error) {
                console.error(error);
            }
        }

        async function deleteRecord(id) {
            try {
                const response = await fetch('../backend/المنشآت.php', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                if (response.ok) {
                    fetchRecords();
                } else {
                    console.error('Error deleting record');
                }
            } catch (error) {
                console.error(error);
            }
        }

        fetchRecords();
    </script>
</body>
</html>

**backend/المنشآت.php**

<?php
// Assuming a database connection is established
require_once 'db.php';

if (isset($_GET['id'])) {
    // Delete record
    $id = $_GET['id'];
    $query = "DELETE FROM المنشآت WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    if ($result) {
        echo json_encode(['message' => 'Record deleted successfully']);
    } else {
        echo json_encode(['error' => 'Error deleting record']);
    }
} else {
    // Fetch records
    $query = "SELECT * FROM المنشآت";
    $result = mysqli_query($conn, $query);
    $records = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $records[] = $row;
    }
    echo json_encode($records);
}
?>