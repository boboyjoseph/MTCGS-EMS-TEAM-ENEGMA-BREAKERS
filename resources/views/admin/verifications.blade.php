@extends('layouts.app')

@section('title', 'Account Creation Approval')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card module-hero">
                <div class="card-body">
                    <h2><i class="fas fa-id-card me-2"></i> Account Creation Approval</h2>
                    <p class="module-hero-subtitle mb-0">Review and approve employee registrations</p>
                </div>
            </div>
        </div>
    </div>

    <!-- SIMPLE BUTTON TABS - GARANTISADONG HIWALAY -->
    <div class="mb-3">
        <a href="?tab=pending" class="btn {{ in_array(request('tab'), ['rejected', 'deactivated', 'credentials', 'status_changes', 'employee_id_changes']) ? 'btn-outline-secondary' : 'btn-primary' }}">
            <i class="fas fa-clock"></i> Pending ({{ $pendingUsers->count() }})
        </a>
        <a href="?tab=rejected" class="btn {{ request('tab') == 'rejected' ? 'btn-primary' : 'btn-outline-secondary' }}">
            <i class="fas fa-times-circle"></i> Rejected ({{ $rejectedUsers->count() }})
        </a>
        <a href="?tab=deactivated" class="btn {{ request('tab') == 'deactivated' ? 'btn-primary' : 'btn-outline-secondary' }}">
            <i class="fas fa-ban"></i> Deactivated ({{ $deactivatedUsers->count() }})
        </a>
        <a href="?tab=credentials" class="btn {{ request('tab') == 'credentials' ? 'btn-primary' : 'btn-outline-secondary' }}">
            <i class="fas fa-envelope"></i> Credentials Not Sent ({{ $pendingCredentials->count() }})
        </a>
        @if(Auth::user()->isSuperAdmin())
            <a href="?tab=status_changes" class="btn {{ request('tab') == 'status_changes' ? 'btn-primary' : 'btn-outline-secondary' }}">
                <i class="fas fa-user-edit"></i> Status Changes ({{ $pendingStatusChanges->count() }})
            </a>
            <a href="?tab=employee_id_changes" class="btn {{ request('tab') == 'employee_id_changes' ? 'btn-primary' : 'btn-outline-secondary' }}">
                <i class="fas fa-id-card"></i> Employee ID Changes ({{ $pendingEmployeeNumberChanges->count() }})
            </a>
        @endif
    </div>

    @if(request('tab') == 'status_changes' && Auth::user()->isSuperAdmin())
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-user-edit text-warning me-2"></i>Pending Employee Status Changes</h5>
            <small class="text-muted">Review changes submitted by branch heads before applying them.</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>Date</th><th>Employee</th><th>Email</th><th>Branch</th><th>Current Status</th><th>Requested Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($pendingStatusChanges as $employee)
                    <tr>
                        <td>{{ optional($employee->status_change_requested_at)->format('Y-m-d H:i') }}</td>
                        <td><strong>{{ $employee->first_name }} {{ $employee->last_name }}</strong></td>
                        <td>{{ $employee->user->email ?? 'N/A' }}</td>
                        <td>{{ $employee->branch->branch_name ?? 'N/A' }}</td>
                        <td><span class="badge bg-secondary">{{ $employee->status ?? 'New Hire' }}</span></td>
                        <td><span class="badge bg-warning text-dark">{{ $employee->pending_status }}</span></td>
                        <td class="text-nowrap">
                            <form action="{{ route('admin.verify.status-change.approve', $employee->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success" onclick="return confirm('Approve this status change?')">Approve</button>
                            </form>
                            <form action="{{ route('admin.verify.status-change.reject', $employee->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="reason" value="Rejected by System Administrator">
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Reject this status change?')">Reject</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5">No pending status changes</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if(request('tab') == 'employee_id_changes' && Auth::user()->isSuperAdmin())
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-id-card text-warning me-2"></i>Pending Employee ID Changes</h5>
            <small class="text-muted">The current Employee ID stays active until HR approves the requested change.</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>Requested</th><th>Employee</th><th>Email</th><th>Branch</th><th>Current ID</th><th>Requested ID</th><th>Submitted By</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($pendingEmployeeNumberChanges as $employee)
                    <tr>
                        <td>{{ optional($employee->employee_number_change_requested_at)->format('Y-m-d H:i') }}</td>
                        <td><strong>{{ $employee->first_name }} {{ $employee->last_name }}</strong></td>
                        <td>{{ $employee->user->email ?? 'N/A' }}</td>
                        <td>{{ $employee->branch->branch_name ?? 'N/A' }}</td>
                        <td><span class="badge bg-secondary">{{ $employee->employee_number }}</span></td>
                        <td><span class="badge bg-warning text-dark">{{ $employee->pending_employee_number }}</span></td>
                        <td>{{ $employee->employeeNumberChangeRequester->name ?? 'N/A' }}</td>
                        <td class="text-nowrap">
                            <form action="{{ route('admin.verify.employee-number.approve', $employee->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success" onclick="return confirm('Approve this Employee ID change?')">Approve</button>
                            </form>
                            <form action="{{ route('admin.verify.employee-number.reject', $employee->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="reason" value="Rejected by HR">
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Reject this Employee ID change?')">Reject</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-5">No pending Employee ID changes</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- PENDING TABLE (visible pag walang tab o pending ang napili) -->
    @if(!request('tab') || request('tab') == 'pending')
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-clock text-warning me-2"></i>Pending Verifications</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Date</th><th>Name</th><th>Email</th><th>Employee #</th><th>Role</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingUsers as $user)
                    <tr>
                        <td>{{ $user->created_at->format('Y-m-d H:i') }}</small></td>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ optional($user->profile)->employee_number ?? 'N/A' }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($user->role) }}</span></td>
                        <td>
                            @php
                                $verificationStatus = optional($user->profile)->status ?? 'New Hire';
                            @endphp
                            <span class="badge {{ $verificationStatus === 'New Hire' ? 'bg-secondary' : ($verificationStatus === '1 Year of Service' ? 'bg-info text-dark' : 'bg-success') }}">
                                {{ $verificationStatus }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#viewModal{{ $user->id }}">View</button>
                            <form action="{{ route('admin.verify.approve', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success me-1" onclick="return confirm('Approve this employee account? The account will be activated and login credentials will be emailed.')">Approve</button>
                            </form>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $user->id }}">Reject</button>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5">No pending verifications</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if(request('tab') == 'credentials')
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-envelope text-warning me-2"></i>Login Credentials Not Emailed</h5>
            <small class="text-muted">Retry after the mail service is available. Credentials remain pending until delivery succeeds.</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>Name</th><th>Email</th><th>Role</th><th>Last Updated</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($pendingCredentials as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td>{{ $user->updated_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.verify.retry-credentials', $user->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-primary" onclick="return confirm('Retry sending login credentials to this email address?')">
                                    <i class="fas fa-paper-plane me-1"></i> Retry Email
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5">No pending credentials emails</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- REJECTED TABLE (visible pag rejected ang napili) -->
    @if(request('tab') == 'rejected')
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-times-circle text-danger me-2"></i>Rejected Registrations</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Date</th><th>Name</th><th>Email</th><th>Employee #</th><th>Role</th><th>Reason</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rejectedUsers as $user)
                    <tr>
                        <td>{{ $user->updated_at->format('Y-m-d H:i') }}</small></td>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ optional($user->profile)->employee_number ?? 'N/A' }}</td>
                        <td><span class="badge bg-danger">{{ ucfirst($user->role) }}</span></td>
                        <td>{{ $user->rejection_reason ?? 'No reason' }}</small></td>
                        <td>
                            <form action="{{ route('admin.verify.approve', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success" onclick="return confirm('Approve?')">Approve</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5">No rejected registrations</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- DEACTIVATED TABLE (visible pag deactivated ang napili) -->
    @if(request('tab') == 'deactivated')
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-ban text-secondary me-2"></i>Deactivated Accounts</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th><th>Email</th><th>Role</th><th>Deactivated Date</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deactivatedUsers as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($user->role) }}</span></td>
                        <td>{{ $user->updated_at->format('Y-m-d H:i') }}</small></td>
                        <td>
                            <form action="{{ route('admin.verify.reactivate', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success" onclick="return confirm('Reactivate?')">Reactivate</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <td><td colspan="5" class="text-center py-5">No deactivated accounts</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<!-- Reject Modals -->
@foreach($pendingUsers as $user)
<div class="modal fade" id="viewModal{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verification details: {{ $user->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row gx-4 gy-3 align-items-start">
                    <div class="col-12">
                        <div class="card border-secondary mb-3 h-100 user-details-card" style="background-color: #ffffff; border-color: #dfe3ea; color: #111827; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);">
                            <div class="card-header" style="background-color: #f8fafc; color: #111827; border-bottom-color: #dfe3ea;"><strong>User Details</strong></div>
                            <div class="card-body p-3" style="background-color: #ffffff; color: #111827;">
                                <table class="table table-sm table-borderless mb-0 verification-detail-table" style="color: #111827;">
                                    <tbody>
                                        <tr>
                                            <th style="width:30%;" class="text-end pe-3" style="color: #111827;">Name</th>
                                            <td style="color: #111827;">{{ $user->name }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-end pe-3" style="color: #111827;">Email</th>
                                            <td style="color: #111827;">{{ $user->email }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-end pe-3" style="color: #111827;">Employee #</th>
                                            <td style="color: #111827;">{{ optional($user->profile)->employee_number ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-end pe-3" style="color: #111827;">Role</th>
                                            <td style="color: #111827;">{{ ucfirst($user->role) }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-end pe-3" style="color: #111827;">Position</th>
                                            <td style="color: #111827;">{{ optional($user->profile)->position ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-end pe-3" style="color: #111827;">Date of Birth</th>
                                            <td style="color: #111827;">{{ optional($user->profile)->date_of_birth ? optional($user->profile->date_of_birth)->format('Y-m-d') : 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-end pe-3" style="color: #111827;">Gender</th>
                                            <td style="color: #111827;">{{ optional($user->profile)->gender ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-end pe-3" style="color: #111827;">Branch</th>
                                            <td style="color: #111827;">{{ optional(optional($user->profile)->branch)->branch_name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-end pe-3" style="color: #111827;">Submitted at</th>
                                            <td style="color: #111827;">{{ $user->created_at->format('Y-m-d H:i') }}</td>
                                        </tr>
                                        @if(optional($user->profile)->contact_number)
                                        <tr>
                                            <th class="text-end pe-3" style="color: #111827;">Contact</th>
                                            <td style="color: #111827;">{{ $user->profile->contact_number }}</td>
                                        </tr>
                                        @endif
                                        @if(optional($user->profile)->address)
                                        <tr>
                                            <th class="text-end pe-3 align-top" style="color: #111827;">Address</th>
                                            <td style="color: #111827;">{{ $user->profile->address }}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <form action="{{ route('admin.verify.approve', $user->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success">Approve</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="rejectModal{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.verify.reject', $user->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Reject: {{ $user->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Reason for rejection:</label>
                    <textarea name="reason" class="form-control" rows="3" required placeholder="Enter reason..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
