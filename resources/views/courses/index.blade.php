<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-center">All Courses</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($courses as $course)
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition duration-200">
                    <h2 class="text-xl font-semibold mb-2">
                        <a href="{{ url('/courses/' . $course->id) }}" class="text-blue-600 hover:underline">
                            {{ $course->course_name }} ({{ $course->course_code }})
                        </a>
                    </h2>
                    <p class="text-gray-700 mb-2">
                        Enrolled: <span class="font-bold">{{ $course->enrolledCount() }}/{{ $course->capacity }}</span>
                    </p>
                    <p class="text-gray-600">
                        Slots Left: <span class="font-semibold">{{ $course->slotsLeft() }}</span>
                    </p>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
