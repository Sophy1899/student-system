@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📖 Course Details</h2>
        <div class="space-x-2">
            <a href="{{ route('courses.edit', $course) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Edit</a>
            <a href="{{ route('courses.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Back</a>
        </div>
    </div>

    <div class="border-t pt-6">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-gray-500 font-semibold">Title:</label>
                <p class="text-lg font-medium">{{ $course->title }}</p>
            </div>
            <div>
                <label class="text-gray-500 font-semibold">Credits:</label>
                <p class="text-lg font-medium">{{ $course->credits }}</p>
            </div>
            <div class="col-span-2">
                <label class="text-gray-500 font-semibold">Description:</label>
                <p class="text-gray-700">{{ $course->description ?: 'No description provided.' }}</p>
            </div>
        </div>

        <div class="mt-8">
            <h3 class="text-xl font-bold mb-4">👨‍🎓 Enrolled Students ({{ $course->students->count() }})</h3>
            @if($course->students->count() > 0)
                <div class="space-y-2">
                    @foreach($course->students as $student)
                        <div class="bg-gray-50 p-3 rounded flex justify-between items-center">
                            <div>
                                <span class="font-semibold">{{ $student->name }}</span>
                                <span class="text-sm text-gray-600 ml-2">{{ $student->email }}</span>
                            </div>
                            <span class="text-sm text-gray-500">Enrolled: {{ $student->pivot->created_at->format('Y-m-d') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 italic">No students enrolled in this course yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection