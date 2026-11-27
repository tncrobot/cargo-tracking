<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - Cargo Tracking System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">
            Cargo Tracking System
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="btn btn-danger">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">

            <h2>Welcome User!</h2>

            <p class="text-muted">
                Welcome, {{ auth()->user()->name }}.
            </p>

            <hr>

            <h5>Cargo Tracking</h5>

            <p>
                You can track your cargo using the cargo tracking system.
            </p>

            <a href="{{ route('cargos.index') }}" class="btn btn-primary">
                Track Cargo
            </a>

        </div>
    </div>

</div>

</body>
</html>