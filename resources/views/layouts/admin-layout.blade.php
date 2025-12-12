<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            height: 100vh;
            position: sticky;
            top: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            transition: all 0.3s;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }

        .sidebar h3 {
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.9);
            margin-bottom: 10px;
            border-radius: 10px;
            transition: all 0.3s;
            padding: 12px 20px;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.2);
            color: #fff;
            transform: translateX(8px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .sidebar .btn-danger {
            width: 100%;
            border-radius: 10px;
            transition: all 0.3s;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            font-weight: bold;
            padding: 12px;
        }

        .sidebar .btn-danger:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(245,87,108,0.4);
        }

        .content {
            padding: 30px;
        }

        .card {
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        @media (max-width: 768px) {
            .sidebar {
                height: auto;
                position: relative;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 sidebar">
                <h3>Restaurant Admin</h3>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Categories</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('meals.index') }}">Meals</a></li>
                    <li class="nav-item mt-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-danger">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>

            <div class="col-md-9 content">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>