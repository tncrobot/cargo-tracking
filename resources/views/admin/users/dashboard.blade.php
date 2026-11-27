<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
</head>
<body>

    <h1>User Dashboard</h1>

    <h2>Welcome {{ auth()->user()->name }}!</h2>

    <p>You can track your cargo here.</p>

    <a href="{{ route('cargos.index') }}">
        Track Cargo
    </a>

</body>
</html>