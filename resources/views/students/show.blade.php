@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">👤 Student Details</h2>
        <div class="space-x-2">
            <a href="{{ route('students.edit', $student) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Edit</a>
            <a href="{{ route('students.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Back</a>
        </div>
    </div>

    <div class="border-t pt-6">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-gray-500 font-semibold">Name:</label>
                <p class="text-lg font-medium">{{ $student->name }}</p>
            </div>
            <div>
                <label class="text-gray-500 font-semibold">Email:</label>
                <p class="text-lg font-medium">{{ $student->email }}</p>
            </div>
            <div>
                <label class="text-gray-500 font-semibold">Phone:</label>
                <p class="text-lg font-medium">{{ $student->phone }}</p>
            </div>
            <div>
                <label class="text-gray-500 font-semibold">Registered:</label>
                <p class="text-lg font-medium">{{ $student->created_at->format('F d, Y') }}</p>
            </div>
        </div>

        <div class="mt-8">
            <h3 class="text-xl font-bold mb-4">📚 Enrolled Courses</h3>
            @if($student->courses->count() > 0)
                <div class="space-y-2">
                    @foreach($student->courses as $course)
                        <div class="bg-gray-50 p-3 rounded flex justify-between items-center">
                            <div>
                                <span class="font-semibold">{{ $course->title }}</span>
                                <span class="text-sm text-gray-600 ml-2">{{ $course->credits }} credits</span>
                            </div>
                            <span class="text-sm text-gray-500">Enrolled: {{ $course->pivot->created_at->format('Y-m-d') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 italic">No courses enrolled yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection