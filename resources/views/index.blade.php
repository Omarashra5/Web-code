<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Back End 💻</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<style>
.dashboard-sidebar {
    background: #343a40;
    padding: 30px;
    min-height: 100vh;
    color: #fff;
}

.dashboard-sidebar h3 {
    font-size: 22px;
    margin-bottom: 20px;
    font-weight: bold;
    color: #ffc107;
}

.dashboard-sidebar .nav-link {
    color: #ddd;
    font-size: 17px;
    padding: 10px 12px;
    border-radius: 8px;
    transition: 0.3s;
}

.dashboard-sidebar .nav-link:hover {
    background: #495057;
    color: #fff;
}

.dashboard-sidebar .btn {
    font-weight: bold;
    border-radius: 5px;
}

</style>
<body>
    <nav class="navbar navbar-expand-sm navbar-dark bg-dark p-3">
    <div class="container">

        <!-- Left Links -->
        <a class="navbar-brand text-white" href="{{ route('home_page') }}">Home</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Middle Items -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('category.index') }}">Category</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('meal.index') }}">Meal</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
            </ul>

            <!-- Search Bar -->
            <form action="" class="d-flex me-3">
                <input class="form-control me-2" type="text" placeholder="Search" name="searchTxt" />
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>

            <!-- Logout Button (Right side) -->
        </div>
        <form action="{{ route('logout') }}" class="" method="post">
            @csrf
            <button class="btn btn-danger ">Logout</button>
        </form>
    </div>
</nav>
         

    <div class="container-fluid">
    <div class="row">
        
        <!-- Sidebar -->
        <div class="col-3 dashboard-sidebar">
            <h3>Core</h3>

            <div class="nav flex-column mb-4">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('category.index') }}" class="nav-link">Categories</a>
                <a href="{{ route('meal.index') }}" class="nav-link">Meals</a>
            </div>

            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button class="btn btn-danger w-50 mb-3">Logout</button>
            </form>

            <a href="{{ route('category.create') }}" class="btn btn-warning  mb-2">Add New Category</a>
            <a href="{{ route('meal.create') }}" class="btn btn-dark border-white">Add New Meal</a>
        </div>

        <!-- Content -->
        <div class="col-9 p-4">
            @yield('content')
        </div>
    </div>
</div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>