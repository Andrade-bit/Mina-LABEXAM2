<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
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
            text-align: center;
        }

        .icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        h2 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #111;
            margin-bottom: 0.5rem;
        }

        p {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 1.5rem;
        }

        p strong { color: #111; }

        .btn-delete {
            width: 100%;
            padding: 0.7rem;
            background: #e53e3e;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            cursor: pointer;
            margin-bottom: 0.8rem;
        }

        .btn-delete:hover { background: #c53030; }

        a {
            display: block;
            font-size: 0.85rem;
            color: #888;
            text-decoration: none;
        }

        a:hover { color: #111; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Delete Student</h2>
        <p>Are you sure you want to delete <strong>{{ $student->name }}</strong>? This action cannot be undone.</p>

        <form action="/students/{{ $student->id }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete">Yes, Delete</button>
        </form>
        <a href="/students">← Cancel</a>
    </div>
</body>
</html>