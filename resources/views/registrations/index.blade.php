@extends('layouts.app')

@section('page-title', 'Registration Management')
@section('page-subtitle', 'Track and manage all course enrollments')

@section('content')
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-green-50 to-teal-50">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-clipboard-list text-green-600 mr-2"></i>Enrollment Records
            </h2>
            <p class="text-sm text-gray-600 mt-1">Monitor all student course registrations</p>
        </div>
        <a href="{{ route('registrations.create') }}" class="px-4 py-2 bg-gradient-to-r from-green-600 to-teal-600 text-white rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105">
            <i class="fas fa-plus-circle mr-2"></i>New Enrollment
        </a>
    </div>

    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registration Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($registrations as $registration)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-400 to-blue-400 flex items-center justify-center text-white text-sm font-bold">
                                    {{ substr($registration->student->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $registration->student->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $registration->student->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                {{ $registration->course->title }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $registration->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Active
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <form action="{{ route('registrations.destroy', $registration) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 transition" onclick="return confirm('Cancel this registration?')">
                                    <i class="fas fa-times-circle mr-1"></i>Cancel
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-clipboard-list text-4xl mb-3 block"></i>
                            No registrations found. Click "New Enrollment" to enroll a student.
                         </td>
                     </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection