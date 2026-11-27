<!DOCTYPE html>
<html>
<head>
    <title>Track Cargo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>Cargo Tracking</h2>
            <p class="text-muted mb-0">
                Shipment Details
            </p>
        </div>

        <div>
            <a href="{{ route('cargos.index') }}"
               class="btn btn-secondary">
                Back
            </a>

            <a href="{{ route('cargos.edit', $cargo) }}"
               class="btn btn-warning">
                Edit
            </a>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tracking Number -->

    <div class="card shadow-sm mb-4">

        <div class="card-body text-center">

            <h6 class="text-muted">
                TRACKING NUMBER
            </h6>

            <h2 class="fw-bold text-primary">
                {{ $cargo->tracking_number }}
            </h2>

            <div class="mt-3">

                @if($cargo->status == 'Delivered')

                    <span class="badge bg-success fs-6">
                        Delivered
                    </span>

                @elseif($cargo->status == 'Cancelled')

                    <span class="badge bg-danger fs-6">
                        Cancelled
                    </span>

                @elseif($cargo->status == 'In Transit')

                    <span class="badge bg-primary fs-6">
                        In Transit
                    </span>

                @else

                    <span class="badge bg-warning text-dark fs-6">
                        {{ $cargo->status }}
                    </span>

                @endif

            </div>

        </div>

    </div>

    <!-- Shipment Information -->

    <div class="row">

        <div class="col-md-6 mb-4">

            <div class="card shadow-sm h-100">

                <div class="card-header">
                    <strong>Sender Information</strong>
                </div>

                <div class="card-body">

                    <p>
                        <strong>Name:</strong>
                        {{ $cargo->sender_name }}
                    </p>

                    <p>
                        <strong>Contact:</strong>
                        {{ $cargo->sender_contact ?? 'N/A' }}
                    </p>

                    <p class="mb-0">
                        <strong>Origin:</strong>
                        {{ $cargo->origin }}
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="card shadow-sm h-100">

                <div class="card-header">
                    <strong>Receiver Information</strong>
                </div>

                <div class="card-body">

                    <p>
                        <strong>Name:</strong>
                        {{ $cargo->receiver_name }}
                    </p>

                    <p>
                        <strong>Contact:</strong>
                        {{ $cargo->receiver_contact ?? 'N/A' }}
                    </p>

                    <p class="mb-0">
                        <strong>Destination:</strong>
                        {{ $cargo->destination }}
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- Cargo Details -->

    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <strong>Cargo Details</strong>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4">
                    <strong>Cargo Type</strong>
                    <p>{{ $cargo->cargo_type ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Weight</strong>
                    <p>
                        {{ $cargo->weight ?? 'N/A' }} kg
                    </p>
                </div>

                <div class="col-md-4">
                    <strong>Shipping Fee</strong>
                    <p>
                        ₱{{ number_format($cargo->shipping_fee ?? 0, 2) }}
                    </p>
                </div>

                <div class="col-md-4">
                    <strong>Estimated Delivery</strong>
                    <p>
                        {{ $cargo->estimated_delivery
                            ? $cargo->estimated_delivery->format('M d, Y')
                            : 'N/A'
                        }}
                    </p>
                </div>

            </div>

        </div>

    </div>

    <!-- Tracking History -->

    <div class="card shadow-sm">

        <div class="card-header">
            <strong>Tracking History</strong>
        </div>

        <div class="card-body">

            @forelse($cargo->histories->sortByDesc('created_at') as $history)

                <div class="border-start border-primary border-3 ps-3 mb-4">

                    <h5 class="mb-1">
                        {{ $history->status }}
                    </h5>

                    <small class="text-muted">
                        {{ $history->created_at->format('M d, Y h:i A') }}
                    </small>

                    @if($history->location)

                        <p class="mb-1 mt-2">
                            <strong>Location:</strong>
                            {{ $history->location }}
                        </p>

                    @endif

                    @if($history->remarks)

                        <p class="mb-0">
                            {{ $history->remarks }}
                        </p>

                    @endif

                </div>

            @empty

                <p class="text-muted mb-0">
                    No tracking history available.
                </p>

            @endforelse

        </div>

    </div>

</div>

</body>
</html>