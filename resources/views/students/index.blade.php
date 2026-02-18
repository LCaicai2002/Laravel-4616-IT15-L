<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-center">All Students</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($students as $student)
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition duration-200">
                    <h2 class="text-xl font-semibold mb-2">
                        <a href="{{ url('/students/' . $student->id) }}" class="text-blue-600 hover:underline">
                            {{ $student->first_name }} {{ $student->last_name }}
                        </a>
                    </h2>
                    <p class="text-gray-700 mb-1">Student Number: <span class="font-bold">{{ $student->student_number }}</span></p>
                    <p class="text-gray-700">Email: <span class="font-semibold">{{ $student->email }}</span></p>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
