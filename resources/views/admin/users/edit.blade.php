<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit User - Heisenbergh</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow">

        <div class="card-body p-4">

            <h2 class="mb-4">Edit User</h2>

            @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('admin.users.update', $user) }}"
                  method="POST">

                @csrf

                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">
                        Name
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $user->name) }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $user->email) }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        New Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control">

                    <small class="text-muted">
                        Leave blank if you don't want to change the password.
                    </small>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Confirm New Password
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control">

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Role
                    </label>

                    <select name="role"
                            class="form-select"
                            required>

                        <option value="user"
                            {{ $user->role === 'user' ? 'selected' : '' }}>
                            User
                        </option>

                        <option value="admin"
                            {{ $user->role === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                    </select>

                </div>

                <button type="submit"
                        class="btn btn-primary">
                    Update User
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>