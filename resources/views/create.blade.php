<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student</title>
    <style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: sans-serif;
    background: #f5f5f5;
    color: #111;
  }

  .container {
    max-width: 400px;
    margin: 60px auto;
    background: #fff;
    padding: 2rem;
    border-radius: 10px;
    border: 1px solid #e5e5e5;
  }

  h2 {
    font-size: 18px;
    font-weight: 500;
    margin-bottom: 1.5rem;
  }

  div { margin-bottom: 1rem; }

  label {
    display: block;
    font-size: 13px;
    color: #666;
    margin-bottom: 5px;
  }

  input {
    width: 100%;
    padding: 8px 10px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    outline: none;
    transition: border-color .15s;
  }

  input:focus { border-color: #999; }

  button {
    padding: 8px 18px;
    font-size: 14px;
    font-weight: 500;
    background: #111;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
  }

  a {
    margin-left: 12px;
    font-size: 13px;
    color: #888;
    text-decoration: none;
  }

  a:hover { color: #111; }
</style>
</head>
<body>
    <div class="container">
        <h2>Add New Student</h2>

        <form action="/students" method="POST">
            @csrf
            <div>
                <label>Name:</label>
                <input type="text" name="name" required>
            </div>
            <div>
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div>
                <label>Age:</label>
                <input type="number" name="age" required>
            </div>
            <button type="submit">Save Student</button>
        </form>
        <a href="/students">Back to List</a>
    </div>
</body>
</html>