<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ========== BASIC STATISTICS ==========
        $totalStudents = Student::count();
        $totalCourses = Course::count();
        $totalRegistrations = Registration::count();
        
        // ========== RECENT STUDENTS ==========
        $recentStudents = Student::latest()->take(5)->get();
        
        // ========== POPULAR COURSES (Most Enrolled) ==========
        $popularCourses = Course::withCount('students')
            ->orderBy('students_count', 'desc')
            ->take(5)
            ->get();
        
        // ========== MONTHLY ENROLLMENT DATA (SQLite Compatible) ==========
        $currentYear = date('Y');
        $registrationsThisYear = Registration::whereYear('created_at', $currentYear)->get();
        
        // Initialize array for 12 months (0-11 for chart)
        $enrollmentData = array_fill(0, 12, 0);
        
        foreach ($registrationsThisYear as $registration) {
            $month = (int)$registration->created_at->format('n') - 1; // 0-11 for array index
            $enrollmentData[$month]++;
        }
        
        // ========== COURSE DISTRIBUTION (SQLite Compatible) ==========
        $allCourses = Course::withCount('students')->get();
        
        // Filter courses with students in PHP instead of SQL HAVING
        $courseDistribution = $allCourses
            ->filter(function($course) {
                return $course->students_count > 0;
            })
            ->map(function($course) {
                return [
                    'title' => $course->title,
                    'count' => $course->students_count
                ];
            });
        
        // If no courses have students, show placeholder
        if ($courseDistribution->isEmpty()) {
            $courseDistribution = collect([
                ['title' => 'No enrollments yet', 'count' => 1]
            ]);
        }
        
        // ========== RECENT REGISTRATIONS ==========
        $recentRegistrations = Registration::with(['student', 'course'])
            ->latest()
            ->take(10)
            ->get();
        
        // ========== ADVANCED STATISTICS ==========
        
        // Average courses per student
        $avgCoursesPerStudent = $totalStudents > 0 
            ? round($totalRegistrations / $totalStudents, 1) 
            : 0;
        
        // Most active student (most enrollments)
        $mostActiveStudent = Student::withCount('courses')
            ->orderBy('courses_count', 'desc')
            ->first();
        
        // Most popular course (highest enrollment)
        $mostPopularCourse = Course::withCount('students')
            ->orderBy('students_count', 'desc')
            ->first();
        
        // Recent activity trend (last 30 days vs previous 30 days)
        $last30Days = Registration::where('created_at', '>=', now()->subDays(30))->count();
        $previous30Days = Registration::whereBetween('created_at', [now()->subDays(60), now()->subDays(30)])->count();
        $trendPercentage = $previous30Days > 0 
            ? round((($last30Days - $previous30Days) / $previous30Days) * 100, 1)
            : ($last30Days > 0 ? 100 : 0);
        
        // Growth trend (positive or negative)
        $trendIcon = $trendPercentage >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';
        $trendColor = $trendPercentage >= 0 ? 'text-green-500' : 'text-red-500';
        
        // Completion rate (students with at least one course)
        $studentsWithCourses = Student::has('courses')->count();
        $completionRate = $totalStudents > 0 
            ? round(($studentsWithCourses / $totalStudents) * 100, 1)
            : 0;
        
        // Course utilization rate
        $coursesWithStudents = Course::has('students')->count();
        $courseUtilization = $totalCourses > 0 
            ? round(($coursesWithStudents / $totalCourses) * 100, 1)
            : 0;
        
        // Weekly registrations (last 7 days)
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Registration::whereDate('created_at', $date)->count();
            $weeklyData[] = [
                'day' => $date->format('D'),
                'count' => $count
            ];
        }
        
        // Top performing students (by course count)
        $topStudents = Student::withCount('courses')
            ->orderBy('courses_count', 'desc')
            ->take(5)
            ->get();
        
        // Recent growth (last 7 days student registrations)
        $newStudentsLastWeek = Student::where('created_at', '>=', now()->subDays(7))->count();
        $newStudentsPreviousWeek = Student::whereBetween('created_at', [now()->subDays(14), now()->subDays(7)])->count();
        $studentGrowth = $newStudentsPreviousWeek > 0 
            ? round((($newStudentsLastWeek - $newStudentsPreviousWeek) / $newStudentsPreviousWeek) * 100, 1)
            : ($newStudentsLastWeek > 0 ? 100 : 0);
        
        return view('dashboard', compact(
            'totalStudents',
            'totalCourses',
            'totalRegistrations',
            'recentStudents',
            'popularCourses',
            'enrollmentData',
            'courseDistribution',
            'recentRegistrations',
            'avgCoursesPerStudent',
            'mostActiveStudent',
            'mostPopularCourse',
            'last30Days',
            'trendPercentage',
            'trendIcon',
            'trendColor',
            'completionRate',
            'courseUtilization',
            'weeklyData',
            'topStudents',
            'newStudentsLastWeek',
            'studentGrowth'
        ));
    }
    
    public function getEnrollmentsCount()
    {
        return response()->json([
            'count' => Registration::count()
        ]);
    }
    
    public function getChartData()
    {
        // Monthly enrollment data for AJAX refresh
        $currentYear = date('Y');
        $registrationsThisYear = Registration::whereYear('created_at', $currentYear)->get();
        
        $enrollmentData = array_fill(0, 12, 0);
        foreach ($registrationsThisYear as $registration) {
            $month = (int)$registration->created_at->format('n') - 1;
            $enrollmentData[$month]++;
        }
        
        // Course distribution
        $allCourses = Course::withCount('students')->get();
        $courseDistribution = $allCourses
            ->filter(function($course) {
                return $course->students_count > 0;
            })
            ->values()
            ->map(function($course) {
                return [
                    'title' => $course->title,
                    'count' => $course->students_count
                ];
            });
        
        return response()->json([
            'enrollmentData' => $enrollmentData,
            'courseDistribution' => $courseDistribution,
            'totalRegistrations' => Registration::count(),
            'totalStudents' => Student::count()
        ]);
    }
}