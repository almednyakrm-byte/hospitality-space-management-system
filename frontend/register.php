<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 h-screen">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
        <div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
            <h2 class="text-3xl font-bold text-slate-900 mb-4">Register</h2>
            <form id="register-form">
                <div class="mb-4">
                    <label for="username" class="block text-sm font-medium text-slate-900">Username</label>
                    <input type="text" id="username" name="username" class="block w-full px-4 py-2 mt-2 text-sm text-gray-700 placeholder-gray-500 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <small id="username-error" class="text-red-500"></small>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-slate-900">Email</label>
                    <input type="email" id="email" name="email" class="block w-full px-4 py-2 mt-2 text-sm text-gray-700 placeholder-gray-500 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Email" required>
                    <small id="email-error" class="text-red-500"></small>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-slate-900">Password</label>
                    <input type="password" id="password" name="password" class="block w-full px-4 py-2 mt-2 text-sm text-gray-700 placeholder-gray-500 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Password" pattern="[A-Za-z0-9!@#$%^&*()_+=-{};:'<>,./?]" required>
                    <small id="password-error" class="text-red-500"></small>
                </div>
                <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-indigo-500 border border-transparent rounded-md hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Register</button>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('register-form');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            if (username === '' || email === '' || password === '') {
                alert('Please fill in all fields');
                return;
            }

            const usernameError = document.getElementById('username-error');
            const emailError = document.getElementById('email-error');
            const passwordError = document.getElementById('password-error');

            if (!username.match(/^[A-Za-z\u0600-\u06FF0-9\s]+$/)) {
                usernameError.textContent = 'Invalid username';
                usernameError.style.display = 'block';
                return;
            } else {
                usernameError.style.display = 'none';
            }

            if (!email.match(/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/)) {
                emailError.textContent = 'Invalid email';
                emailError.style.display = 'block';
                return;
            } else {
                emailError.style.display = 'none';
            }

            if (!password.match(/^[A-Za-z0-9!@#$%^&*()_+=-{};:'<>,./?]+$/)) {
                passwordError.textContent = 'Invalid password';
                passwordError.style.display = 'block';
                return;
            } else {
                passwordError.style.display = 'none';
            }

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '../backend/auth.php?action=register', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    alert('Registration successful');
                    window.location.href = '../index.php';
                } else {
                    alert('Registration failed');
                }
            };
            xhr.send(`username=${username}&email=${email}&password=${password}`);
        });
    </script>
</body>
</html>