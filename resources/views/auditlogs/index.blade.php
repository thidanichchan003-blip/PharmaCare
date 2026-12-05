@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Audit Log Management</h2>
    <p class="text-muted">
        Monitor system activities and database changes
    </p>
</div>

<div class="card shadow-sm p-4">

    <form method="GET"
          action="{{ route('auditlogs.index') }}"
          class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search user, table or action..."
               value="{{ $search }}">

        <button class="btn btn-primary">
            Search
        </button>

        <a href="{{ route('auditlogs.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Table Name</th>
                    <th>Record ID</th>
                    <th>Action</th>
                    <th>Action Date</th>
                    <th>Details</th>
                </tr>
            </thead>

            <tbody>

                @forelse($logs as $log)

                <tr>
                    <td>{{ $log->AuditLogID }}</td>

                    <td>
                        {{ $log->user->Username ?? 'System' }}
                    </td>

                    <td>{{ $log->TableName }}</td>

                    <td>{{ $log->RecordID }}</td>

                    <td>
                        @php
                            $action = strtoupper($log->ActionType);

                            $color = match($action) {
                                'INSERT', 'CREATE' => 'success',
                                'UPDATE' => 'primary',
                                'DELETE', 'DEACTIVATE' => 'danger',
                                'LOGIN' => 'info',
                                default => 'secondary'
                            };
                        @endphp

                        <span class="badge bg-{{ $color }}">
                            {{ $log->ActionType }}
                        </span>
                    </td>

                    <td>
                        {{ $log->ActionDate?->format('d M Y H:i:s') ?? '-' }}
                    </td>

                    <td>
                        <button class="btn btn-sm btn-outline-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#log{{ $log->AuditLogID }}">

                            <i class="bi bi-eye"></i> View

                        </button>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="7"
                        class="text-center text-muted py-4">

                        No audit logs found.

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $logs->links('pagination::bootstrap-5') }}

</div>

@foreach($logs as $log)

<div class="modal fade"
     id="log{{ $log->AuditLogID }}"
     tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Audit Log Details #{{ $log->AuditLogID }}
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <h6 class="fw-bold text-danger">
                    Old Value
                </h6>

                <pre class="bg-light p-3 rounded text-wrap">{{ $log->OldValue ?? 'No previous value' }}</pre>

                <h6 class="fw-bold text-success">
                    New Value
                </h6>

                <pre class="bg-light p-3 rounded text-wrap">{{ $log->NewValue ?? 'No new value' }}</pre>

            </div>

            <div class="modal-footer">

                <button class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>

    </div>

</div>

@endforeach

@endsection