<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        .header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        h2 {
            font-size: 1.3rem;
            font-weight: 600;
            color: #111;
        }

        label {
            display: block;
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 0.3rem;
        }

        input {
            width: 100%;
            padding: 0.6rem 0.8rem;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.95rem;
            margin-bottom: 1rem;
            outline: none;
            transition: border 0.2s;
            color: #111;
        }

        input:focus { border-color: #111; }

        button {
            width: 100%;
            padding: 0.7rem;
            background: #111;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            cursor: pointer;
            margin-bottom: 0.8rem;
            transition: background 0.2s;
        }

        button:hover { background: #333; }

        a {
            display: block;
            text-align: center;
            font-size: 0.85rem;
            color: #888;
            text-decoration: none;
            transition: color 0.2s;
        }

        a:hover { color: #111; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <h2>Edit Student</h2>
        </div>

        <form action="/students/{{ $student->id }}" method="POST">
            @csrf
            @method('PUT')
            <label>Name</label>
            <input type="text" name="name" value="{{ $student->name }}" required>
            <label>Email</label>
            <input type="email" name="email" value="{{ $student->email }}" required>
            <label>Age</label>
            <input type="number" name="age" value="{{ $student->age }}" required>
            <button type="submit">Update Student</button>
        </form>

        <a href="/students">← Back to List</a>
    </div>
</body>
</html>