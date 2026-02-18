<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $course->course_name }} Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">{{ $course->course_name }} ({{ $course->course_code }})</h1>
        <p class="mb-2">Capacity: <span class="font-bold">{{ $course->enrolledCount() }}/{{ $course->capacity }}</span> students enrolled</p>
        <p class="mb-4">Slots left: <span class="font-semibold">{{ $course->slotsLeft() }}</span></p>

        <h2 class="text-xl font-semibold mb-2">Enrolled Students</h2>
        @if($course->students->count() > 0)
            <ul class="list-disc pl-5 space-y-1">
                @foreach($course->students as $student)
                    <li>
                        {{ $student->first_name }} {{ $student->last_name }} ({{ $student->student_number }})
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-600">No students enrolled yet.</p>
        @endif

        <a href="{{ url('/courses') }}" class="inline-block mt-4 text-blue-600 hover:underline">← Back to courses</a>
    </div>

</body>
</html>
