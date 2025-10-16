<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | ToDoList App</title>
    <style>
        :root {
            --blue: #2563eb;
            --blue-dark: #1d4ed8;
            --gray-light: #f8fafc;
            --gray-dark: #1e293b;
            --text-muted: #475569;
            --app-font: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            font-family: var(--app-font);
            background-color: var(--gray-light);
            color: var(--gray-dark);
            height: 100%;
        }

        header {
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--blue-dark);
            text-decoration: none;
        }

        nav a {
            text-decoration: none;
            color: var(--gray-dark);
            margin-left: 1.5rem;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        nav a:hover {
            color: var(--blue-dark);
        }

        .hero {
            text-align: center;
            padding: 6rem 1rem 4rem;
            background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gray-dark);
            margin-bottom: 1rem;
        }

        .hero p {
            color: var(--text-muted);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto 2rem;
        }

        .hero a {
            background-color: var(--blue);
            color: white;
            padding: 0.8rem 1.8rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            font-size: 1rem;
            transition: background-color 0.2s ease, transform 0.1s ease;
            display: inline-block;
        }

        .hero a:hover {
            background-color: var(--blue-dark);
            transform: translateY(-2px);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            max-width: 900px;
            margin: 4rem auto;
            padding: 0 1rem;
        }

        .card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem 1.5rem;
            text-align: center;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
        }

        .card h3 {
            color: var(--blue-dark);
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .card p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        footer {
            background-color: #ffffff;
            text-align: center;
            padding: 1.5rem;
            color: var(--text-muted);
            border-top: 1px solid #e2e8f0;
            margin-top: 4rem;
        }

        footer a {
            color: var(--blue);
            text-decoration: none;
            font-weight: 500;
        }

        footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 640px) {
            .hero h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

    <header>
        <a href="/" class="logo">📝 ToDoList 📝</a>
        <nav>
            <a href="{{ route('toDoList.index') }}">Tasks</a>
            <a href="{{ route('toDoList.create') }}">Create</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Organize Your Day, Effortlessly</h1>
        <p>Welcome to your personal task manager. Create, update, and manage all your tasks in one clean and intuitive interface.</p>
        <a href="{{ route('toDoList.index') }}">Get Started →</a>
    </section>

    <section class="features">
        <div class="card">
            <h3>Easy to Use</h3>
            <p>Simple and fast interface to add and edit your daily tasks without complications.</p>
        </div>
        <div class="card">
            <h3>Stay Organized</h3>
            <p>Manage deadlines, priorities, and keep your workflow on track every day.</p>
        </div>
        <div class="card">
            <h3>Accessible Anywhere</h3>
            <p>Access your to-do list from any device with an internet connection.</p>
        </div>
    </section>

    <footer>
        <p>© {{ date('Y') }} ToDoList App Crafted by <a href="https://github.com/LXLLXVX/">Lallave</a>.</p>
    </footer>

</body>
</html>
