<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - Heisenbergh</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            margin: 0;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            min-height: 100vh;
            background: #0f172a;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            z-index: 1000;
        }

        .brand {
            padding: 24px 20px;
            border-bottom: 1px solid #334155;
        }

        .brand h3 {
            margin: 0;
            font-weight: 700;
        }

        .brand small {
            color: #94a3b8;
        }

        .menu-title {
            padding: 20px 20px 8px;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .sidebar a,
        .logout-btn {
            display: block;
            width: 100%;
            padding: 13px 20px;
            color: #cbd5e1;
            text-decoration: none;
            border: none;
            background: transparent;
            text-align: left;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .logout-btn:hover {
            background: #1e293b;
            color: white;
        }

        .sidebar .active {
            background: #2563eb;
            color: white;
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 18px 30px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content {
            padding: 30px;
        }

        /* WELCOME */
        .welcome-card {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 25px;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
        }

        .welcome-card h2 {
            font-weight: 700;
        }

        /* STAT CARDS */
        .stat-card {
            border: none;
            border-radius: 15px;
            background: white;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.06);
            height: 100%;
        }

        .stat-title {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .blue {
            background: #dbeafe;
        }

        .yellow {
            background: #fef3c7;
        }

        .purple {
            background: #ede9fe;
        }

        .green {
            background: #dcfce7;
        }

        /* GENERAL CARD */
        .dashboard-card {
            border: none;
            border-radius: 15px;
            background: white;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.06);
        }

        /* WEATHER */
        .weather-header {
            padding: 22px;
            border-bottom: 1px solid #e2e8f0;
        }

        .weather-body {
            padding: 22px;
        }

        .weather-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            height: 100%;
        }

        .weather-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .weather-value {
            color: #0f172a;
            font-size: 20px;
            font-weight: 700;
        }

        /* TABLE */
        .table-card {
            overflow: hidden;
        }

        .table-card .card-header {
            background: white;
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        table {
            margin-bottom: 0 !important;
        }

        th {
            color: #64748b !important;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            vertical-align: middle;
        }

        /* MOBILE */
        @media (max-width: 991px) {

            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
            }
        }

        @media (max-width: 767px) {

            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 18px;
            }

            .topbar {
                padding: 15px 18px;
            }
        }
    </style>
</head>

<body>

<!-- ===================================================== -->
<!-- SIDEBAR -->
<!-- ===================================================== -->

<div class="sidebar">

    <div class="brand">
        <h3>📦 Heisenbergh</h3>
        <small>Cargo Tracking System</small>
    </div>

    <div class="menu-title">
        Main Menu
    </div>

    <a
        href="{{ route('admin.dashboard') }}"
        class="active"
    >
        🏠 Dashboard
    </a>

    <a href="{{ route('cargos.index') }}">
        📦 Cargo Management
    </a>

    <a href="{{ route('admin.users.index') }}">
        👥 User Management
    </a>

    <div class="menu-title">
        System
    </div>

    <a href="#">
        📊 Reports
    </a>

    <a href="#">
        ⚙️ Settings
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit" class="logout-btn">
            🚪 Logout
        </button>
    </form>

</div>


<!-- ===================================================== -->
<!-- MAIN CONTENT -->
<!-- ===================================================== -->

<div class="main">

    <!-- TOP BAR -->

    <div class="topbar">

        <div>
            <strong>Admin Dashboard</strong>
        </div>

        <div class="text-muted">
            👤 {{ auth()->user()->name ?? 'Administrator' }}
        </div>

    </div>


    <div class="content">

        <!-- ================================================= -->
        <!-- WELCOME -->
        <!-- ================================================= -->

        <div class="welcome-card">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <h2>
                        Welcome Admin! 👋
                    </h2>

                    <p class="mb-0">
                        Manage your cargo tracking system,
                        users, and delivery information from one place.
                    </p>

                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <a
                        href="{{ route('cargos.create') }}"
                        class="btn btn-light"
                    >
                        + Add New Cargo
                    </a>

                </div>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- STATISTICS -->
        <!-- ================================================= -->

        <div class="row g-4 mb-4">

            <!-- TOTAL CARGO -->

            <div class="col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Total Cargo
                            </div>

                            <div class="stat-number">
                                {{ $totalCargos }}
                            </div>

                        </div>

                        <div class="stat-icon blue">
                            📦
                        </div>

                    </div>

                </div>

            </div>


            <!-- PENDING -->

            <div class="col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Pending Cargo
                            </div>

                            <div class="stat-number">
                                {{ $pendingCargos }}
                            </div>

                        </div>

                        <div class="stat-icon yellow">
                            ⏳
                        </div>

                    </div>

                </div>

            </div>


            <!-- IN TRANSIT -->

            <div class="col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                In Transit
                            </div>

                            <div class="stat-number">
                                {{ $inTransitCargos }}
                            </div>

                        </div>

                        <div class="stat-icon purple">
                            🚚
                        </div>

                    </div>

                </div>

            </div>


            <!-- DELIVERED -->

            <div class="col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="d-flex justify-content-between">

                        <div>

                            <div class="stat-title">
                                Delivered
                            </div>

                            <div class="stat-number">
                                {{ $deliveredCargos }}
                            </div>

                        </div>

                        <div class="stat-icon green">
                            ✅
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- USERS -->
        <!-- ================================================= -->

        <div class="dashboard-card mb-4">

            <div class="card-body p-4">

                <div class="row align-items-center">

                    <div class="col-md-8">

                        <h5 class="mb-1">
                            👥 Total Registered Users
                        </h5>

                        <p class="text-muted mb-0">
                            Number of users currently registered
                            in the system.
                        </p>

                    </div>

                    <div class="col-md-4 text-md-end mt-3 mt-md-0">

                        <span
                            class="display-6 fw-bold text-primary"
                        >
                            {{ $totalUsers }}
                        </span>

                        <a
                            href="{{ route('admin.users.index') }}"
                            class="btn btn-outline-primary ms-3"
                        >
                            Manage Users
                        </a>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- WEATHER -->
        <!-- ================================================= -->

        <div class="dashboard-card mb-4">

            <div class="weather-header">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h4 class="mb-1">
                            🌤️ Weather Information
                        </h4>

                        <small class="text-muted">
                            Current weather from OpenWeather API
                        </small>

                    </div>

                    @if(isset($weatherResult) && $weatherResult['success'])

                        <span class="badge bg-success">
                            API Connected
                        </span>

                    @else

                        <span class="badge bg-warning text-dark">
                            Unavailable
                        </span>

                    @endif

                </div>

            </div>


            <div class="weather-body">

                <!-- SEARCH -->

                <form
                    method="GET"
                    action="{{ route('admin.dashboard') }}"
                    class="mb-4"
                >

                    <div class="input-group">

                        <input
                            type="text"
                            name="city"
                            class="form-control"
                            placeholder="Enter city name..."
                            value="{{ $city ?? '' }}"
                            required
                        >

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            🔍 Search Weather
                        </button>

                    </div>

                    <!--<small class="text-muted">
                        Example: Davao, Manila, Cebu, Tokyo, London
                    </small> -->

                </form>


                <!-- WEATHER RESULT -->

                @if(
                    isset($weatherResult)
                    && $weatherResult['success']
                    && $weatherResult['weather']
                )

                    <div class="row g-3">

                        <!-- CITY -->

                        <div class="col-md-6 col-lg-4">

                            <div class="weather-box">

                                <div class="weather-label">
                                    📍 Location / City
                                </div>

                                <div class="weather-value">
                                    {{ $weatherResult['weather']['city'] }}
                                </div>

                            </div>

                        </div>


                        <!-- TEMPERATURE -->

                        <div class="col-md-6 col-lg-4">

                            <div class="weather-box">

                                <div class="weather-label">
                                    🌡️ Temperature
                                </div>

                                <div class="weather-value">
                                    {{ number_format($weatherResult['weather']['temperature'], 1) }}
                                    °C
                                </div>

                            </div>

                        </div>


                        <!-- CONDITION -->

                        <div class="col-md-6 col-lg-4">

                            <div class="weather-box">

                                <div class="weather-label">
                                    ☁️ Condition
                                </div>

                                <div class="weather-value text-capitalize">
                                    {{ $weatherResult['weather']['condition'] }}
                                </div>

                            </div>

                        </div>


                        <!-- HUMIDITY -->

                        <div class="col-md-6 col-lg-6">

                            <div class="weather-box">

                                <div class="weather-label">
                                    💧 Humidity
                                </div>

                                <div class="weather-value">
                                    {{ $weatherResult['weather']['humidity'] }}%
                                </div>

                            </div>

                        </div>


                        <!-- WIND -->

                        <div class="col-md-6 col-lg-6">

                            <div class="weather-box">

                                <div class="weather-label">
                                    💨 Wind Speed
                                </div>

                                <div class="weather-value">
                                    {{ $weatherResult['weather']['wind_speed'] }}
                                    m/s
                                </div>

                            </div>

                        </div>

                    </div>

                @else

                    <div class="alert alert-warning mb-0">

                        <strong>
                            ⚠️ Weather Information Unavailable
                        </strong>

                        <div class="mt-1">

                            {{ $weatherResult['message'] ?? 'Enter a city above to search for weather information.' }}

                        </div>

                    </div>

                @endif

            </div>

        </div>


        <!-- ================================================= -->
        <!-- RECENT CARGO -->
        <!-- ================================================= -->

        <div class="dashboard-card table-card">

            <div class="card-header">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-1">
                            📦 Recent Cargo
                        </h5>

                        <small class="text-muted">
                            Latest cargo records
                        </small>

                    </div>

                    <a
                        href="{{ route('cargos.index') }}"
                        class="btn btn-sm btn-outline-primary"
                    >
                        View All
                    </a>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>
                                Tracking Number
                            </th>

                            <th>
                                Sender
                            </th>

                            <th>
                                Receiver
                            </th>

                            <th>
                                Origin
                            </th>

                            <th>
                                Destination
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($recentCargos as $cargo)

                            <tr>

                                <td>

                                    <strong>
                                        {{ $cargo->tracking_number }}
                                    </strong>

                                </td>

                                <td>
                                    {{ $cargo->sender_name }}
                                </td>

                                <td>
                                    {{ $cargo->receiver_name }}
                                </td>

                                <td>
                                    {{ $cargo->origin }}
                                </td>

                                <td>
                                    {{ $cargo->destination }}
                                </td>

                                <td>

                                    @php

                                        $badgeClass = match($cargo->status) {

                                            'Pending'
                                                => 'bg-warning text-dark',

                                            'Picked Up'
                                                => 'bg-info text-dark',

                                            'In Transit'
                                                => 'bg-primary',

                                            'Arrived at Hub'
                                                => 'bg-secondary',

                                            'Out for Delivery'
                                                => 'bg-info text-dark',

                                            'Delivered'
                                                => 'bg-success',

                                            'Cancelled'
                                                => 'bg-danger',

                                            default
                                                => 'bg-secondary',

                                        };

                                    @endphp


                                    <span class="badge {{ $badgeClass }}">

                                        {{ $cargo->status }}

                                    </span>

                                </td>

                                <td>

                                    <a
                                        href="{{ route('cargos.show', $cargo) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        View
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="7"
                                    class="text-center text-muted py-4"
                                >
                                    📦 No cargo records yet.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>