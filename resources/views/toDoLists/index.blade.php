<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>toDoList</title>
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
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem; 
            padding-right: 1rem;
        }

        .content-border {
            border: 1px solid #e5e7eb; 
            background: #ffffff;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .page-title {
            text-align: center;
            font-size: 1.8rem;
            margin: 1.5rem 0;
            color: #111827; 
        }

        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        li {
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 0;
        }

        li:last-child {
            border-bottom: none;
        }

        .task-title {
            font-weight: 600;
            font-size: 1.1rem;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .task-description {
            color: #475569;
            font-size: 0.95rem;
            margin-left: 0.5rem;
        }

        .btn {
            display: inline-block;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background-color 0.2s ease, transform 0.1s ease;
            margin-top: 0.5rem;
        }

        .btn-edit {
            background-color: #f59e0b;
        }

        .btn-edit:hover {
            background-color: #d97706;
            transform: translateY(-2px);
        }

        .btn-delete {
            background-color: #dc2626;
        }

        .btn-delete:hover {
            background-color: #b91c1c;
            transform: translateY(-2px);
        }

        .btn-create {
            background-color: #2563eb; 
            padding: 0.6rem 1rem;
            text-align: center;
            display: block;
            margin: 2rem auto 1rem;
            max-width: 200px;
        }

        .btn-create:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
        }

        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            text-align: center;
        }

        .actions {
            margin-top: 0.5rem;
            display: flex;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <h1 class="page-title">Tasks</h1>
    <div class="container-sm">

        <div class="content-border">
            <ul>
                @forelse ($toDoList as $task)
                    <li>
                        <div class="task-title">{{ $task->title }}</div>
                        <div class="task-description">{{ $task->description }}</div>

                        <div class="actions">
                            <a href="{{ route('toDoList.edit', $task->id) }}" class="btn btn-edit">Edit</a>

                            <form action="{{ route('toDoList.destroy', $task->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li>No tasks available.</li>
                @endforelse
            </ul>
        </div>

        <a href="{{ route('toDoList.create') }}" class="btn btn-create">CREATE MORE</a>
    </div>
</body>
</html>
