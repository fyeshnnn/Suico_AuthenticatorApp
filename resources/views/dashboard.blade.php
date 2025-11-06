<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Authenticator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-800">Authenticator</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">
                        <h3 class="text-lg font-medium text-gray-800">Welcome, 
                            @php
                                $nameParts = explode(' ', auth()->user()->name);
                                echo count($nameParts) >= 2 ? $nameParts[0] . ' ' . $nameParts[1] : $nameParts[0];
                            @endphp
                        </h3>
                    </span>
                    <!-- Add the form wrapper and CSRF token -->
                    <form method="POST" action="/logout">
                        @csrf
                        <button 
                            type="submit" 
                            class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 transition duration-200"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Dashboard</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-blue-800">User Information</h3>
                            <div class="mt-2 space-y-2">
                                <p><strong class="text-gray-700">Name:</strong> {{ auth()->user()->name }}</p>
                                <p><strong class="text-gray-700">Email:</strong> {{ auth()->user()->email }}</p>
                                <p><strong class="text-gray-700">Member since:</strong> {{ auth()->user()->created_at->format('F j, Y') }}</p>
                            </div>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-green-800">Account Status</h3>
                            <div class="mt-2">
                                <p class="text-green-600">✓ Your account is active and secure</p>
                                <p class="text-gray-600 mt-2">Last login: {{ now()->format('g:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-800 mb-2">Welcome to Your Dashboard!</h3>
                        <p class="text-gray-600">
                            You have successfully authenticated with Laravel. This is a protected route that only 
                            logged-in users can access. Try logging out and then accessing this page again - 
                            you'll be redirected to the login page!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>