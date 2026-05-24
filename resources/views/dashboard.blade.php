@extends('layouts.app')

@section('page-title', 'Analytics Dashboard')
@section('page-subtitle', 'Real-time insights and statistics of your educational institution')

@section('content')
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }
    
    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out forwards;
    }
    
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
    .delay-300 { animation-delay: 0.3s; }
    .delay-400 { animation-delay: 0.4s; }
    .delay-500 { animation-delay: 0.5s; }
    
    .stat-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
    }
    
    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .refresh-btn {
        transition: transform 0.3s ease;
    }
    
    .refresh-btn:hover {
        transform: rotate(180deg);
    }
</style>




<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Students Card -->
    <div class="bg-white rounded-xl shadow-lg p-6 stat-card animate-fade-in-up">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Students</p>
                <p class="text-3xl font-bold text-gray-800 mt-2" id="totalStudents">{{ $totalStudents }}</p>
                <p class="text-xs text-green-500 mt-2">
                    <i class="fas fa-user-plus mr-1"></i> +{{ $newStudentsLastWeek }} this week
                    @if($studentGrowth != 0)
                        ({{ $studentGrowth > 0 ? '+' : '' }}{{ $studentGrowth }}%)
                    @endif
                </p>
            </div>
            <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center shadow-lg">
                <i class="fas fa-users text-white text-2xl"></i>
            </div>
        </div>
        <div class="mt-4">
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="gradient-bg h-2 rounded-full" style="width: {{ min(($totalStudents / 100) * 100, 100) }}%"></div>
            </div>
        </div>
    </div>

    <!-- Total Courses Card -->
    <div class="bg-white rounded-xl shadow-lg p-6 stat-card animate-fade-in-up delay-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Courses</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalCourses }}</p>
                <p class="text-xs text-blue-500 mt-2">
                    <i class="fas fa-check-circle mr-1"></i> {{ $courseUtilization }}% utilized
                </p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-lg">
                <i class="fas fa-book text-white text-2xl"></i>
            </div>
        </div>
        <div class="mt-4">
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full" style="width: {{ $courseUtilization }}%"></div>
            </div>
        </div>
    </div>

    <!-- Total Enrollments Card -->
    <div class="bg-white rounded-xl shadow-lg p-6 stat-card animate-fade-in-up delay-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Enrollments</p>
                <p class="text-3xl font-bold text-gray-800 mt-2" id="totalEnrollments">{{ $totalRegistrations }}</p>
                <p class="text-xs text-purple-500 mt-2">
                    <i class="fas fa-chart-line mr-1"></i> {{ $avgCoursesPerStudent }} avg per student
                </p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center shadow-lg">
                <i class="fas fa-clipboard-list text-white text-2xl"></i>
            </div>
        </div>
        <div class="mt-4">
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-2 rounded-full" style="width: {{ min(($totalRegistrations / 200) * 100, 100) }}%"></div>
            </div>
        </div>
    </div>

    <!-- Completion Rate Card -->
    <div class="bg-white rounded-xl shadow-lg p-6 stat-card animate-fade-in-up delay-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Completion Rate</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $completionRate }}%</p>
                <p class="text-xs {{ $trendColor }} mt-2">
                    <i class="fas {{ $trendIcon }} mr-1"></i> {{ abs($trendPercentage) }}% from last month
                </p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center shadow-lg">
                <i class="fas fa-trophy text-white text-2xl"></i>
            </div>
        </div>
        <div class="mt-4">
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-green-500 to-green-600 h-2 rounded-full" style="width: {{ $completionRate }}%"></div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Enrollment Trends Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6 animate-fade-in-up delay-200">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">📈 Enrollment Trends</h3>
                <p class="text-sm text-gray-500">Monthly student registrations for {{ date('Y') }}</p>
            </div>
            <div class="flex space-x-2">
                <button class="px-3 py-1 text-xs bg-purple-100 text-purple-600 rounded-lg">Yearly</button>
                <button class="px-3 py-1 text-xs text-gray-500 hover:bg-gray-100 rounded-lg">Monthly</button>
            </div>
        </div>
        <canvas id="enrollmentChart" height="250"></canvas>
    </div>

    <!-- Course Distribution Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6 animate-fade-in-up delay-300">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">🎯 Course Popularity</h3>
                <p class="text-sm text-gray-500">Student distribution by course</p>
            </div>
            <i class="fas fa-chart-pie text-purple-500 text-2xl"></i>
        </div>
        <canvas id="courseDistributionChart" height="250"></canvas>
    </div>
</div>

<!-- Second Row Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Weekly Activity Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6 animate-fade-in-up delay-400">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">📊 Weekly Activity</h3>
                <p class="text-sm text-gray-500">Registrations in the last 7 days</p>
            </div>
            <i class="fas fa-calendar-week text-blue-500 text-2xl"></i>
        </div>
        <canvas id="weeklyChart" height="250"></canvas>
    </div>

    <!-- Top Students Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6 animate-fade-in-up delay-500">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">🏆 Top Performing Students</h3>
                <p class="text-sm text-gray-500">Most course enrollments</p>
            </div>
            <i class="fas fa-medal text-yellow-500 text-2xl"></i>
        </div>
        <canvas id="topStudentsChart" height="250"></canvas>
    </div>
</div>

<!-- Recent Activity & Popular Courses -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Registrations -->
    <div class="bg-white rounded-xl shadow-lg p-6 animate-fade-in-up delay-200">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">🔄 Recent Registrations</h3>
                <p class="text-sm text-gray-500">Latest enrollment activity</p>
            </div>
            <a href="{{ route('registrations.index') }}" class="text-purple-600 text-sm hover:text-purple-700 transition">
                View all <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="space-y-4 max-h-96 overflow-y-auto">
            @forelse($recentRegistrations as $registration)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition group">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 gradient-bg rounded-full flex items-center justify-center text-white font-bold shadow-md">
                        {{ strtoupper(substr($registration->student->name, 0, 2)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">{{ $registration->student->name }}</p>
                        <p class="text-xs text-gray-500">
                            <i class="fas fa-book-open mr-1"></i> {{ $registration->course->title }}
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500">{{ $registration->created_at->diffForHumans() }}</p>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1 text-xs"></i> Enrolled
                    </span>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <i class="fas fa-clipboard-list text-gray-300 text-4xl mb-2"></i>
                <p class="text-gray-500">No recent registrations</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Popular Courses -->
    <div class="bg-white rounded-xl shadow-lg p-6 animate-fade-in-up delay-300">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">🔥 Popular Courses</h3>
                <p class="text-sm text-gray-500">Most enrolled programs</p>
            </div>
            <i class="fas fa-fire text-orange-500 text-2xl"></i>
        </div>
        <div class="space-y-4">
            @forelse($popularCourses as $course)
            <div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-gray-700">{{ $course->title }}</span>
                    <span class="text-sm font-semibold text-purple-600">{{ $course->students_count }} students</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="gradient-bg h-3 rounded-full transition-all duration-500" style="width: {{ $totalRegistrations > 0 ? ($course->students_count / $totalRegistrations) * 100 : 0 }}%"></div>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <i class="fas fa-book text-gray-300 text-4xl mb-2"></i>
                <p class="text-gray-500">No courses available</p>
            </div>
            @endforelse
        </div>
        
        @if($mostPopularCourse)
        <div class="mt-6 p-4 bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg">
            <p class="text-xs text-gray-600">Most Popular Course</p>
            <p class="font-bold text-gray-800">{{ $mostPopularCourse->title }}</p>
            <p class="text-sm text-gray-600">{{ $mostPopularCourse->students_count }} enrollments</p>
        </div>
        @endif
    </div>
</div>

<!-- Recent Students List -->
<div class="bg-white rounded-xl shadow-lg p-6 animate-fade-in-up">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h3 class="text-lg font-bold text-gray-800">👨‍🎓 Newest Students</h3>
            <p class="text-sm text-gray-500">Recently joined members</p>
        </div>
        <a href="{{ route('students.index') }}" class="text-purple-600 text-sm hover:text-purple-700 transition">
            View all <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Courses</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recentStudents as $student)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-8 h-8 gradient-bg rounded-full flex items-center justify-center text-white text-xs font-bold mr-3">
                                {{ strtoupper(substr($student->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ $student->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $student->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $student->phone }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->created_at->diffForHumans() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">
                            {{ $student->courses->count() }} courses
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-user-graduate text-4xl mb-3 block"></i>
                        No students found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Chart instances
    let enrollmentChart, courseChart, weeklyChart, topStudentsChart;
    
    // Data from PHP
    const enrollmentData = @json($enrollmentData);
    const courseDistribution = @json($courseDistribution);
    const weeklyData = @json($weeklyData);
    const topStudents = @json($topStudents);
    
    // Initialize all charts
    function initCharts() {
        // Enrollment Chart (Line)
        const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
        enrollmentChart = new Chart(enrollmentCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Enrollments',
                    data: enrollmentData,
                    borderColor: 'rgb(139, 92, 246)',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: 'rgb(139, 92, 246)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointStyle: 'circle'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                let value = context.raw || 0;
                                return `${label}: ${value} student${value !== 1 ? 's' : ''}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        
        // Course Distribution Chart (Doughnut)
        const courseCtx = document.getElementById('courseDistributionChart').getContext('2d');
        const courseLabels = courseDistribution.map(c => c.title.length > 20 ? c.title.substring(0, 20) + '...' : c.title);
        const courseCounts = courseDistribution.map(c => c.count);
        
        courseChart = new Chart(courseCtx, {
            type: 'doughnut',
            data: {
                labels: courseLabels,
                datasets: [{
                    data: courseCounts,
                    backgroundColor: [
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                        'rgba(236, 72, 153, 0.8)'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 11
                            },
                            generateLabels: function(chart) {
                                const data = chart.data;
                                if (data.labels.length && data.labels[0] === 'No enrollments yet') {
                                    return [];
                                }
                                return Chart.defaults.plugins.legend.labels.generateLabels(chart);
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} student${value !== 1 ? 's' : ''} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
        
        // Weekly Activity Chart (Bar)
        const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
        weeklyChart = new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: weeklyData.map(d => d.day),
                datasets: [{
                    label: 'Registrations',
                    data: weeklyData.map(d => d.count),
                    backgroundColor: 'rgba(139, 92, 246, 0.6)',
                    borderColor: 'rgb(139, 92, 246)',
                    borderWidth: 1,
                    borderRadius: 8,
                    barPercentage: 0.7,
                    categoryPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Registrations: ${context.raw}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        
        // Top Students Chart (Horizontal Bar)
        const studentsCtx = document.getElementById('topStudentsChart').getContext('2d');
        const studentNames = topStudents.map(s => s.name.length > 15 ? s.name.substring(0, 15) + '...' : s.name);
        const studentCounts = topStudents.map(s => s.courses_count);
        
        topStudentsChart = new Chart(studentsCtx, {
            type: 'bar',
            data: {
                labels: studentNames,
                datasets: [{
                    label: 'Courses Enrolled',
                    data: studentCounts,
                    backgroundColor: 'rgba(16, 185, 129, 0.6)',
                    borderColor: 'rgb(16, 185, 129)',
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Courses: ${context.raw}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
    
    // Refresh data function
    async function refreshData() {
        const refreshBtn = document.querySelector('.refresh-btn');
        refreshBtn.disabled = true;
        refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Refreshing...';
        
        try {
            const response = await fetch('/api/chart-data');
            const data = await response.json();
            
            // Update statistics
            document.getElementById('totalStudents').innerText = data.totalStudents;
            document.getElementById('totalEnrollments').innerText = data.totalRegistrations;
            
            // Update enrollment chart
            enrollmentChart.data.datasets[0].data = data.enrollmentData;
            enrollmentChart.update();
            
            // Update course distribution chart
            const newLabels = data.courseDistribution.map(c => c.title.length > 20 ? c.title.substring(0, 20) + '...' : c.title);
            const newCounts = data.courseDistribution.map(c => c.count);
            courseChart.data.labels = newLabels;
            courseChart.data.datasets[0].data = newCounts;
            courseChart.update();
            
            // Show success message
            showNotification('Data refreshed successfully!', 'success');
        } catch (error) {
            console.error('Error refreshing data:', error);
            showNotification('Error refreshing data', 'error');
        } finally {
            refreshBtn.disabled = false;
            refreshBtn.innerHTML = '<i class="fas fa-sync-alt text-purple-600 mr-2"></i>Refresh Data';
        }
    }
    
    // Show notification
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg transform transition-all duration-500 ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        } text-white`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
                <span>${message}</span>
            </div>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.opacity = '0';
            setTimeout(() => notification.remove(), 500);
        }, 3000);
    }
    
    // Auto-refresh every 30 seconds (optional)
    let autoRefreshInterval;
    
    function startAutoRefresh() {
        autoRefreshInterval = setInterval(() => {
            refreshData();
        }, 30000);
    }
    
    function stopAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
        }
    }
    
    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', () => {
        initCharts();
        // startAutoRefresh(); // Uncomment to enable auto-refresh
    });
    
    // Clean up on page unload
    window.addEventListener('beforeunload', () => {
        stopAutoRefresh();
    });
</script>
@endsection