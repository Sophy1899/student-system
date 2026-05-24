@extends('layouts.app')

@section('page-title', 'Course Catalog')
@section('page-subtitle', 'Browse and manage all available courses')

@section('content')
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-blue-50 to-purple-50">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-book-open text-blue-600 mr-2"></i>Course Catalog
            </h2>
            <p class="text-sm text-gray-600 mt-1">Explore all available courses and programs</p>
        </div>
        <a href="{{ route('courses.create') }}" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105">
            <i class="fas fa-plus-circle mr-2"></i>Add Course
        </a>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($courses as $course)
            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover border border-gray-100">
                <div class="bg-gradient-to-r from-blue-500 to-purple-500 p-4">
                    <div class="flex justify-between items-start">
                        <h3 class="text-lg font-bold text-white">{{ $course->title }}</h3>
                        <span class="bg-white bg-opacity-20 px-2 py-1 rounded-lg text-white text-xs">
                            {{ $course->credits }} credits
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-gray-600 text-sm mb-4 min-h-[60px]">
                        {{ Str::limit($course->description, 80) ?: 'No description available' }}
                    </p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center space-x-1">
                            <i class="fas fa-users text-purple-500"></i>
                            <span class="text-sm text-gray-600">{{ $course->students_count }} students</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <i class="fas fa-clock text-blue-500"></i>
                            <span class="text-sm text-gray-600">{{ $course->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-gray-200">
                        <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                            <i class="fas fa-eye mr-1"></i>View Details
                        </a>
                        <div class="space-x-2">
                            <a href="{{ route('courses.edit', $course) }}" class="text-yellow-600 hover:text-yellow-800 text-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Delete this course?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <i class="fas fa-book text-gray-300 text-6xl mb-4"></i>
                <p class="text-gray-500">No courses found. Click "Add Course" to create one.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection