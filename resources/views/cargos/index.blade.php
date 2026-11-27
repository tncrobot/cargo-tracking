<!DOCTYPE html>
<html>
<head>
    <title>Cargo Tracking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Cargo Tracking System</h2>
            <p class="text-muted mb-0">Cargo Management</p>
        </div>

        <a href="{{ route('cargos.create') }}" class="btn btn-primary">
            + Add Cargo
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Tracking Number</th>
                            <th>Sender</th>
                            <th>Receiver</th>
                            <th>Origin</th>
                            <th>Destination</th>
                            <th>Status</th>
                            <th width="220">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($cargos as $cargo)

                        <tr>

                            <td>
                                <strong>{{ $cargo->tracking_number }}</strong>
                            </td>

                            <td>{{ $cargo->sender_name }}</td>

                            <td>{{ $cargo->receiver_name }}</td>

                            <td>{{ $cargo->origin }}</td>

                            <td>{{ $cargo->destination }}</td>

                            <td>

                                @if($cargo->status == 'Delivered')
                                    <span class="badge bg-success">
                                        Delivered
                                    </span>
                                @elseif($cargo->status == 'Cancelled')
                                    <span class="badge bg-danger">
                                        Cancelled
                                    </span>
                                @elseif($cargo->status == 'In Transit')
                                    <span class="badge bg-primary">
                                        In Transit
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        {{ $cargo->status }}
                                    </span>
                                @endif

                            </td>

                            <td>

                                <a href="{{ route('cargos.show', $cargo) }}"
                                   class="btn btn-sm btn-info text-white">
                                    View
                                </a>

                                <a href="{{ route('cargos.edit', $cargo) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('cargos.destroy', $cargo) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this cargo?')">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No cargo records found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

</body>
</html>