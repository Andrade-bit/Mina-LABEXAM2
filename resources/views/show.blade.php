<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Students</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 750px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        h2 {
            font-size: 1.3rem;
            font-weight: 600;
            color: #111;
        }

        .btn-add {
            padding: 0.5rem 1rem;
            background: #111;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .btn-add:hover { background: #333; }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f9f9f9;
            border-bottom: 1px solid #eee;
        }

        th {
            padding: 0.8rem 1rem;
            text-align: left;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #888;
        }

        td {
            padding: 0.85rem 1rem;
            font-size: 0.9rem;
            color: #333;
            border-bottom: 1px solid #f0f0f0;
        }

        tr:last-child td { border-bottom: none; }

        tr:hover td { background: #fafafa; }

        .actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-edit {
            padding: 0.3rem 0.7rem;
            background: #f0f0f0;
            color: #333;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.8rem;
        }

        .btn-edit:hover { background: #e0e0e0; }

        .btn-delete {
            padding: 0.3rem 0.7rem;
            background: #fefefe;
            color: #880000;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.8rem;
        }

        .btn-delete:hover { background: #ffe0e0; }

        .empty {
            text-align: center;
            padding: 2rem;
            color: #aaa;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>All Students</h2>
            <a href="/create" class="btn-add">+ Add Student</a>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->age }}</td>
                        <td>
                            <div class="actions">
                                <a href="/update/{{ $student->id }}" class="btn-edit">Edit</a>
                                <a href="/delete/{{ $student->id }}" class="btn-delete">Delete</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty">No students found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>