<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>

<body >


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
            <form action="{{ route('search') }}" method="GET" class="d-flex me-3">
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

    <div class="container mt-5">
        <div class="row">
            @foreach ($result as $show)
            <div class="col-3">
                <div class="card p-3 text-light bg-secondary">
                    <img src="{{ asset('storage/'.$show->image) }}" height="200" alt="">
                    <h3 class="text-center">{{ $show->name }}</h3>
                    <p>{{ $show->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
