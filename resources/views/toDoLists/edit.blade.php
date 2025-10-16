<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <style>
        :root {
            --app-font: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
        }

        html, body {
            font-family: var(--app-font);
            background-color: #f8fafc;
            color: #0f172a;
            margin: 0;
            padding: 0;
        }

        .container-sm {
            max-width: 42rem;
            margin: 2rem auto;
            padding: 1rem;
        }

        .content-border {
            border: 1px solid #e5e7eb;
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
        }

        .page-title {
            text-align: center;
            font-size: 1.7rem;
            margin-bottom: 1.5rem;
            color: #111827;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.2s ease;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 1rem;
        }

        button,
        a.btn {
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 0.6rem 1.2rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        button:hover,
        a.btn:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
        }

        a.btn-secondary {
            background-color: #64748b;
        }

        a.btn-secondary:hover {
            background-color: #475569;
        }
    </style>
</head>
<body>
    <div class="container-sm">
        <h1 class="page-title">Edit Task</h1>
        <div class="content-border">
            <form action="{{ route('toDoList.update', $toDoList->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div>
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="{{ $toDoList->title }}" required>
                </div>

                <div>
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required>{{ $toDoList->description }}</textarea>
                </div>

                <div class="button-group">
                    <button type="submit">Update Task</button>
                    <a href="{{ route('toDoList.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
