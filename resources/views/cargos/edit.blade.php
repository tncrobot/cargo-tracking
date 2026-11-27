<!DOCTYPE html>
<html>
<head>
    <title>Edit Cargo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Edit Cargo</h2>
            <p class="text-muted mb-0">
                {{ $cargo->tracking_number }}
            </p>
        </div>

        <a href="{{ route('cargos.show', $cargo) }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('cargos.update', $cargo) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <h5 class="mb-3">Sender Information</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sender Name</label>

                        <input type="text"
                               name="sender_name"
                               class="form-control"
                               value="{{ old('sender_name', $cargo->sender_name) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sender Contact</label>

                        <input type="text"
                               name="sender_contact"
                               class="form-control"
                               value="{{ old('sender_contact', $cargo->sender_contact) }}">
                    </div>

                </div>

                <h5 class="mb-3 mt-3">Receiver Information</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Receiver Name</label>

                        <input type="text"
                               name="receiver_name"
                               class="form-control"
                               value="{{ old('receiver_name', $cargo->receiver_name) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Receiver Contact</label>

                        <input type="text"
                               name="receiver_contact"
                               class="form-control"
                               value="{{ old('receiver_contact', $cargo->receiver_contact) }}">
                    </div>

                </div>

                <h5 class="mb-3 mt-3">Shipment Information</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Origin</label>

                        <input type="text"
                               name="origin"
                               class="form-control"
                               value="{{ old('origin', $cargo->origin) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Destination</label>

                        <input type="text"
                               name="destination"
                               class="form-control"
                               value="{{ old('destination', $cargo->destination) }}"
                               required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Cargo Type</label>

                        <input type="text"
                               name="cargo_type"
                               class="form-control"
                               value="{{ old('cargo_type', $cargo->cargo_type) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Weight (kg)</label>

                        <input type="number"
                               step="0.01"
                               name="weight"
                               class="form-control"
                               value="{{ old('weight', $cargo->weight) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Shipping Fee</label>

                        <input type="number"
                               step="0.01"
                               name="shipping_fee"
                               class="form-control"
                               value="{{ old('shipping_fee', $cargo->shipping_fee) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select" required>

                            @foreach([
                                'Pending',
                                'Picked Up',
                                'In Transit',
                                'Arrived at Hub',
                                'Out for Delivery',
                                'Delivered',
                                'Cancelled'
                            ] as $status)

                                <option value="{{ $status }}"
                                    {{ $cargo->status == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Estimated Delivery
                        </label>

                        <input type="date"
                               name="estimated_delivery"
                               class="form-control"
                               value="{{ old(
                                   'estimated_delivery',
                                   $cargo->estimated_delivery
                                       ? $cargo->estimated_delivery->format('Y-m-d')
                                       : ''
                               ) }}">
                    </div>

                </div>

                <button type="submit"
                        class="btn btn-primary">
                    Update Cargo
                </button>

                <a href="{{ route('cargos.show', $cargo) }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>