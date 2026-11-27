<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Details - Heisenbergh</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow">

        <div class="card-body p-4">

            <h2 class="mb-4">
                User Details
            </h2>

            <div class="row mb-3">

                <div class="col-md-3">
                    <strong>Name:</strong>
                </div>

                <div class="col-md-9">
                    {{ $user->name }}
                </div>

            </div>

            <div class="row mb-3">

                <div class="col-md-3">
                    <strong>Email:</strong>
                </div>

                <div class="col-md-9">
                    {{ $user->email }}
                </div>

            </div>

            <div class="row mb-3">

                <div class="col-md-3">
                    <strong>Role:</strong>
                </div>

                <div class="col-md-9">

                    @if($user->role === 'admin')

                        <span class="badge bg-danger">
                            Admin
                        </span>

                    @else

                        <span class="badge bg-primary">
                            User
                        </span>

                    @endif

                </div>

            </div>

            <div class="row mb-3">

                <div class="col-md-3">
                    <strong>Created:</strong>
                </div>

                <div class="col-md-9">
                    {{ $user->created_at->format('M d, Y h:i A') }}
                </div>

            </div>

            <div class="row mb-4">

                <div class="col-md-3">
                    <strong>Updated:</strong>
                </div>

                <div class="col-md-9">
                    {{ $user->updated_at->format('M d, Y h:i A') }}
                </div>

            </div>

            <a href="{{ route('admin.users.edit', $user) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-secondary">
                Back
            </a>

        </div>

    </div>

</div>

</body>
</html>