<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Enrollment & Account Creation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            height: 100vh;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 700px;
        }

        h1, h2, h3 {
            color: #333;
        }

        form {
            max-width: 100%;
            padding: 20px;
            margin-bottom: 40px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input, select, button {
            display: block;
            width: 100%;
            margin: 10px 0 20px 0;
            padding: 10px;
            font-size: 16px;
            border-radius: 4px;
            border: 1px solid #aaa;
        }

        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        .alert {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }

        hr {
            margin: 40px 0;
            border: none;
            border-top: 1px solid #ccc;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Student Account & Enrollment</h1>

        {{-- Display success or error messages --}}
        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        {{-- Section 1: Create new student account --}}
        <form action="{{ url('/students') }}" method="POST">
            @csrf
            <h2>Create New Student Account</h2>
            <p>Fill this to add a new student to the database.</p>

            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="text" name="student_number" placeholder="Student Number" required>
            <input type="email" name="email" placeholder="Email" required>

            <button type="submit">Create Student Account</button>
        </form>

        <hr>

        {{-- Section 2: Enroll existing student in a course --}}
        <form action="{{ url('/enrollment') }}" method="POST">
            @csrf
            <h2>Enroll Existing Student in a Course</h2>
            <p>Select a student already in the database and assign a course.</p>

            <h3>Select Student:</h3>
            <select name="student_id" required>
                <option value="">-- Select Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">
                        {{ $student->first_name }} {{ $student->last_name }} ({{ $student->student_number }})
                    </option>
                @endforeach
            </select>

            <h3>Select Course:</h3>
            <select name="course_id" required>
                <option value="">-- Select Course --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">
                        {{ $course->course_name }} ({{ $course->course_code }})
                    </option>
                @endforeach
            </select>

            <button type="submit">Enroll Student</button>
        </form>
    </div>

</body>
</html>
