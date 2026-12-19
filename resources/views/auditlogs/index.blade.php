@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')

<style>
    .audit-card {
        background: #ffffff;
        border: 1px solid #e3eeee;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .audit-icon {
        width: 48px;
        height: 48px;
        background: #e8f7f5;
        color: #3ebbb1;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .audit-table thead th {
        background: #3ebbb1;
        color: white;
        padding: 12px;
        white-space: nowrap;
    }

    .audit-table td {
        padding: 14px 12px;
        vertical-align: middle;
    }

    .audit-value {
        background: #f5fbfa;
        border: 1px solid #e3eeee;
        border-radius: 8px;
        padding: 15px;
        max-height: 350px;
        overflow: auto;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        font-size: 13px;
    }
</style>

<div class="mb-4">

    <h2 class="fw-bold">Audit Logs</h2>

    <p class="text-muted">
        Monitor employee activities and database changes.
    </p>

</div>

{{-- Activity Statistics --}}

<div class="row g-3 mb-4">

    <div class="col-md-4">

        <div class="audit-card shadow-sm">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <div class="text-muted mb-2">
                        Total Activities
                    </div>

                    <h2 class="fw-bold mb-0"
                        style="color:#258e87">

                        {{ number_format($totalActivities) }}

                    </h2>

                </div>

                <div class="audit-icon">

                    <i class="bi bi-clipboard-data"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="audit-card shadow-sm">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <div class="text-muted mb-2">
                        Today's Activities
                    </div>

                    <h2 class="fw-bold mb-0"
                        style="color:#258e87">

                        {{ number_format($todayActivities) }}

                    </h2>

                </div>

                <div class="audit-icon">

                    <i class="bi bi-calendar-check"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="audit-card shadow-sm">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <div class="text-muted mb-2">
                        Active Employees Today
                    </div>

                    <h2 class="fw-bold mb-0"
                        style="color:#258e87">

                        {{ number_format($activeEmployees) }}

                    </h2>

                </div>

                <div class="audit-icon">

                    <i class="bi bi-people"></i>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- Search and Filters --}}

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">

            <i class="bi bi-funnel"
               style="color:#3ebbb1"></i>

            Filter Activities

        </h5>

        <form method="GET"
              action="{{ route('auditlogs.index') }}">

            <div class="row g-3">

                <div class="col-lg-4 col-md-6">

                    <label class="form-label">
                        Search
                    </label>

                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Employee, module or record ID">

                </div>

                <div class="col-lg-2 col-md-6">

                    <label class="form-label">
                        Action
                    </label>

                    <select name="action"
                            class="form-select">

                        <option value="">
                            All Actions
                        </option>

                        @foreach(['INSERT', 'UPDATE', 'DELETE', 'LOGIN', 'LOGOUT'] as $action)

                            <option value="{{ $action }}"
                                @selected(request('action') == $action)>

                                {{ $action }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-lg-2 col-md-6">

                    <label class="form-label">
                        Module
                    </label>

                    <select name="table"
                            class="form-select">

                        <option value="">
                            All Modules
                        </option>

                        @foreach($tables as $table)

                            <option value="{{ $table }}"
                                @selected(request('table') == $table)>

                                {{ $table }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-lg-2 col-md-6">

                    <label class="form-label">
                        From Date
                    </label>

                    <input type="date"
                           name="date_from"
                           class="form-control"
                           value="{{ request('date_from') }}">

                </div>

                <div class="col-lg-2 col-md-6">

                    <label class="form-label">
                        To Date
                    </label>

                    <input type="date"
                           name="date_to"
                           class="form-control"
                           value="{{ request('date_to') }}">

                </div>

            </div>

            <div class="d-flex gap-2 mt-3">

                <button type="submit"
                        class="btn text-white"
                        style="background:#3ebbb1">

                    <i class="bi bi-search"></i>
                    Search

                </button>

                <a href="{{ route('auditlogs.index') }}"
                   class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-clockwise"></i>
                    Reset

                </a>

            </div>

        </form>

    </div>

</div>


{{-- Activity History --}}

<div class="card border-0 shadow-sm">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between
                    align-items-center mb-3">

            <h5 class="fw-bold mb-0">

                <i class="bi bi-clock-history"
                   style="color:#3ebbb1"></i>

                Activity History

            </h5>

            <span class="text-muted small">

                {{ $logs->total() }} records found

            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover audit-table">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Employee</th>
                        <th>Module</th>
                        <th>Record ID</th>
                        <th>Action</th>
                        <th>Date & Time</th>
                        <th>Details</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($logs as $log)

                        @php

                            $badgeClass = match($log->ActionType) {
                                'INSERT' => 'bg-success',
                                'UPDATE' => 'bg-info text-dark',
                                'DELETE' => 'bg-danger',
                                'LOGIN' => 'bg-primary',
                                'LOGOUT' => 'bg-secondary',
                                default => 'bg-dark'
                            };

                        @endphp

                        <tr>

                            <td>

                                #{{ $log->AuditLogID }}

                            </td>

                            <td>

                                @if($log->user)

                                    <div class="fw-semibold">

                                        <i class="bi bi-person-circle"
                                           style="color:#3ebbb1"></i>

                                        {{ $log->user->Username }}

                                    </div>

                                    <small class="text-muted">

                                        User #{{ $log->UserID }}

                                    </small>

                                @else

                                    <span class="text-muted">

                                        Not recorded

                                    </span>

                                @endif

                            </td>

                            <td>

                                {{ $log->TableName }}

                            </td>

                            <td>

                                #{{ $log->RecordID }}

                            </td>

                            <td>

                                <span class="badge {{ $badgeClass }}">

                                    {{ $log->ActionType }}

                                </span>

                            </td>

                            <td>

                                <div>

                                    {{ $log->ActionDate?->format('d M Y') ?? '-' }}

                                </div>

                                <small class="text-muted">

                                    {{ $log->ActionDate?->format('h:i:s A') ?? '' }}

                                </small>

                            </td>

                            <td>

                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#auditModal{{ $log->AuditLogID }}">

                                    <i class="bi bi-eye"></i>
                                    View

                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center text-muted py-5">

                                <i class="bi bi-clipboard-x fs-2"></i>

                                <p class="mt-2 mb-0">

                                    No audit records found.

                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-3">

            {{ $logs->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>


{{-- Audit Detail Modals --}}

@foreach($logs as $log)

    @php

        $formatAuditValue = function ($value) {

            if (!$value) {
                return 'No data recorded.';
            }

            $decoded = json_decode($value, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return 'Unstructured data hidden.';
            }

            $redact = function ($data) use (&$redact) {

                if (!is_array($data)) {
                    return $data;
                }

                foreach ($data as $key => $item) {

                    if (preg_match('/password|passwd|secret|token|credential|hash|api.?key/i', (string) $key)) {

                        $data[$key] = '[Hidden]';

                    } elseif (is_array($item)) {

                        $data[$key] = $redact($item);

                    }
                }

                return $data;
            };

            return json_encode(
                $redact($decoded),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            );
        };

    @endphp

    <div class="modal fade"
         id="auditModal{{ $log->AuditLogID }}"
         tabindex="-1"
         aria-hidden="true">

        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

            <div class="modal-content border-0 shadow">

                <div class="modal-header text-white"
                     style="background:#3ebbb1">

                    <h5 class="modal-title">

                        <i class="bi bi-clipboard-data"></i>

                        Audit Details #{{ $log->AuditLogID }}

                    </h5>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal">

                    </button>

                </div>

                <div class="modal-body p-4">

                    <div class="row g-3 mb-4">

                        <div class="col-md-3">

                            <small class="text-muted">
                                Employee
                            </small>

                            <div class="fw-semibold">

                                {{ $log->user->Username ?? 'Not recorded' }}

                            </div>

                        </div>

                        <div class="col-md-3">

                            <small class="text-muted">
                                Module
                            </small>

                            <div class="fw-semibold">

                                {{ $log->TableName }}

                            </div>

                        </div>

                        <div class="col-md-3">

                            <small class="text-muted">
                                Record ID
                            </small>

                            <div class="fw-semibold">

                                #{{ $log->RecordID }}

                            </div>

                        </div>

                        <div class="col-md-3">

                            <small class="text-muted">
                                Action
                            </small>

                            <div class="fw-semibold">

                                {{ $log->ActionType }}

                            </div>

                        </div>

                    </div>

                    <div class="mb-4">

                        <small class="text-muted">
                            Activity Date
                        </small>

                        <div class="fw-semibold">

                            {{ $log->ActionDate?->format('d M Y, h:i:s A') ?? '-' }}

                        </div>

                    </div>

                    <hr>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <h6 class="fw-bold text-danger">

                                <i class="bi bi-arrow-left-circle"></i>

                                Old Value

                            </h6>

                            <pre class="audit-value">{{ $formatAuditValue($log->OldValue) }}</pre>

                        </div>

                        <div class="col-md-6">

                            <h6 class="fw-bold text-success">

                                <i class="bi bi-arrow-right-circle"></i>

                                New Value

                            </h6>

                            <pre class="audit-value">{{ $formatAuditValue($log->NewValue) }}</pre>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Close

                    </button>

                </div>

            </div>

        </div>

    </div>

@endforeach

@endsection