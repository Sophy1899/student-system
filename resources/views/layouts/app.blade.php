<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Management System</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .sidebar-item {
            transition: all 0.3s ease;
        }
        .sidebar-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: translateX(5px);
        }
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-72 bg-white shadow-2xl overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-600 to-blue-600 flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold gradient-text">EduTrack</h1>
                        <p class="text-xs text-gray-500">Student Management System</p>
                    </div>
                </div>
            </div>
            
            <nav class="p-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:text-white transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-purple-600 to-blue-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-purple-600 hover:to-blue-600 hover:text-white' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <a href="{{ route('students.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:text-white transition-all duration-300 {{ request()->routeIs('students.*') ? 'bg-gradient-to-r from-purple-600 to-blue-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-purple-600 hover:to-blue-600 hover:text-white' }}">
                    <i class="fas fa-users w-5"></i>
                    <span class="font-medium">Students</span>
                </a>
                
                <a href="{{ route('courses.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:text-white transition-all duration-300 {{ request()->routeIs('courses.*') ? 'bg-gradient-to-r from-purple-600 to-blue-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-purple-600 hover:to-blue-600 hover:text-white' }}">
                    <i class="fas fa-book w-5"></i>
                    <span class="font-medium">Courses</span>
                </a>
                
                <a href="{{ route('registrations.index') }}" class="sidebar-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:text-white transition-all duration-300 {{ request()->routeIs('registrations.*') ? 'bg-gradient-to-r from-purple-600 to-blue-600 text-white shadow-lg' : 'hover:bg-gradient-to-r hover:from-purple-600 hover:to-blue-600 hover:text-white' }}">
                    <i class="fas fa-clipboard-list w-5"></i>
                    <span class="font-medium">Registrations</span>
                </a>
            </nav>
            
            <div class="absolute bottom-0 w-72 p-4 border-t border-gray-200">
                <div class="bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg p-4">
                    <p class="text-xs text-gray-600">Total Enrollments</p>
                    <p class="text-2xl font-bold gradient-text" id="total-enrollments">0</p>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Top Navigation -->
            <div class="bg-white shadow-md sticky top-0 z-10">
                <div class="px-8 py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            @yield('page-title', 'Dashboard')
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">@yield('page-subtitle', 'Welcome back! Here\'s what\'s happening today.')</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-600 to-blue-600 flex items-center justify-center text-white font-bold">
                                AD
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Admin User</p>
                                <p class="text-xs text-gray-500">Administrator</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            <div class="px-8 py-4">
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md mb-6 animate-pulse" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md mb-6" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        // Update total enrollments count
        fetch('/api/enrollments-count')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-enrollments').innerText = data.count;
            });
    </script>
</body>
</html>