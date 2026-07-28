<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الأماكن للضيافة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4 pt-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">نظام إدارة الأماكن للضيافة</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism bg-slate-900 p-4 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold mb-4">معلومات عامة</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div class="bg-slate-800 p-4 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-2">إجمالي الحجوزات</h3>
                    <p id="total-reservations" class="text-lg"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-2">إجمالي المستخدمين</h3>
                    <p id="total-users" class="text-lg"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-2">إجمالي الدخل</h3>
                    <p id="total-income" class="text-lg"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-2">إجمالي النفقات</h3>
                    <p id="total-expenses" class="text-lg"></p>
                </div>
            </div>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='buildings.php'">إدارة المنشآت</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='reservations.php'">إدارة الحجوزات</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='users.php'">إدارة المستخدمين</button>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-reservations').innerText = data.totalReservations;
                document.getElementById('total-users').innerText = data.totalUsers;
                document.getElementById('total-income').innerText = data.totalIncome;
                document.getElementById('total-expenses').innerText = data.totalExpenses;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a backend API that returns the stats in JSON format. The API endpoint is assumed to be `/api/stats`. You'll need to replace this with your actual API endpoint.

The JavaScript code fetches the stats from the API and updates the HTML elements with the received data.

The CSS code adds a glassmorphism effect to the dashboard layout, with a dark background and a blurred overlay.

The PHP code checks if the user is authenticated and redirects them to the login page if they're not.