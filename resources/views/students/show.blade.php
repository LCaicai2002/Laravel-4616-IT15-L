<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $student->first_name }} {{ $student->last_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">{{ $student->first_name }} {{ $student->last_name }}</h1>
        <p class="mb-2">Student Number: <span class="font-bold">{{ $student->student_number }}</span></p>
        <p class="mb-4">Email: <span class="font-semibold">{{ $student->email }}</span></p>

        <h2 class="text-xl font-semibold mb-2">Enrolled Courses</h2>
        @if($student->courses->count() > 0)
            <ul class="list-disc pl-5 space-y-1">
                @foreach($student->courses as $course)
                    <li>
                        <a href="{{ url('/courses/' . $course->id) }}" class="text-blue-600 hover:underline">
                            {{ $course->course_name }} ({{ $course->course_code }})
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-600">This student is not enrolled in any courses yet.</p>
        @endif

        <a href="{{ url('/students') }}" class="inline-block mt-4 text-blue-600 hover:underline">← Back to students</a>
    </div>

</body>
</html>
