<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clients — ClientFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --accent: #2e7df7; }
        body { background: #f4f7fc; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 240px; min-height: 100vh; background: #1a3c5e; color: #fff; position: fixed; top: 0; left: 0; padding: 28px 0 0; }
        .sidebar .brand { font-size: 1.1rem; font-weight: 700; padding: 0 24px 24px; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar a { color: rgba(255,255,255,.75); text-decoration: none; display: flex; align-items: center; gap: 10px; padding: 12px 24px; font-size: .9rem; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: rgba(255,255,255,.1); }
        .sidebar-bottom { position: absolute; bottom: 0; width: 100%; border-top: 1px solid rgba(255,255,255,.1); }
        .profile-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .85rem; color: #fff; flex-shrink: 0; }
        .profile-name { color: #fff; font-size: .85rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .profile-email { color: rgba(255,255,255,.45); font-size: .72rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .logout-btn { background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1); color: rgba(255,255,255,.6); width: 100%; padding: 8px; border-radius: 8px; font-size: .85rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .logout-btn:hover { background: rgba(255,255,255,.15); color: #fff; }
        .main { margin-left: 240px; padding: 36px; }
        .profile-section { padding: 16px 24px; display: flex; align-items: center; gap: 12px; cursor: pointer; transition: background .2s; }
        .profile-section:hover { background: rgba(255,255,255,.07); }
        .badge-new      { background: #e3f0ff; color: #2e7df7; }
        .badge-followup { background: #fff3cd; color: #856404; }
        .badge-offer    { background: #fff0e0; color: #d4620a; }
        .badge-payment  { background: #d1f5d3; color: #1a7f2e; }
        .badge-lost     { background: #fde8e8; color: #c0392b; }
        .badge-onhold   { background: #ececec; color: #666; }
        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: .8rem; font-weight: 600; white-space: nowrap; }
        .table { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
        .table thead th { background: #1a3c5e; color: #fff; border: none; padding: 14px 12px; font-weight: 500; font-size: .85rem; white-space: nowrap; }
        .table tbody td { padding: 12px 12px; vertical-align: middle; border-color: #f0f0f0; font-size: .88rem; }
        .table tbody tr:hover { background: #f8fbff; }
        @media (max-width: 1200px) {
            .main { padding: 20px; }
            .table thead th, .table tbody td { padding: 10px 8px; font-size: .8rem; }
        }
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .sidebar .brand-text, .sidebar .nav-label, .profile-section, .profile-name, .profile-email { display: none; }
            .sidebar a { justify-content: center; padding: 14px; }
            .sidebar a i { font-size: 1.2rem; margin: 0; }
            .main { margin-left: 60px; padding: 16px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand"><i class="bi bi-layers-fill me-2"></i><span class="brand-text">ClientFlow</span></div>
    <div class="mt-3">
        <a href="/dashboard"><i class="bi bi-speedometer2"></i><span class="nav-label"> Dashboard</span></a>
        <a href="/clients" class="active"><i class="bi bi-people-fill"></i><span class="nav-label"> Clients</span></a>
    </div>
    <div class="sidebar-bottom">
        <a href="/profile" class="profile-section" style="text-decoration:none;">
            <div class="profile-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div style="flex:1;min-width:0;">
                <div class="profile-name">{{ Auth::user()->name }}</div>
                <div class="profile-email">{{ Auth::user()->email }}</div>
            </div>
        </a>
        <form method="POST" action="/logout" style="padding:0 16px 16px;">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-left"></i><span class="nav-label"> Logout</span>
            </button>
        </form>
    </div>
</div>

<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Clients</h4>
            <p class="text-muted small mb-0">Manage all your client relationships</p>
        </div>
        <a href="/clients/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Client
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="GET" action="/clients" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name or company..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                @foreach(['New Lead','Follow Up','Offer Sent','Payment Done','Lost','On Hold'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary btn-sm">Filter</button>
            <a href="/clients" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Company</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Source</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Follow Up</th>
                    <th>Remarks</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $client->name }}</td>
                    <td>{{ $client->company ?? '—' }}</td>
                    <td>{{ $client->phone }}</td>
                    <td>{{ $client->email ?? '—' }}</td>
                    <td>{{ $client->source }}</td>
                    <td>{{ $client->service ?? '—' }}</td>
                    <td>
                        @php
                            $badgeClass = match($client->status) {
                                'New Lead' => 'badge-new', 'Follow Up' => 'badge-followup',
                                'Offer Sent' => 'badge-offer', 'Payment Done' => 'badge-payment',
                                'Lost' => 'badge-lost', 'On Hold' => 'badge-onhold', default => 'badge-new',
                            };
                        @endphp
                        <span class="status-badge {{ $badgeClass }}">{{ $client->status }}</span>
                    </td>
                    <td>
                        @if($client->follow_up_date)
                            @php $today = now()->startOfDay(); $fud = $client->follow_up_date->startOfDay(); @endphp
                            @if($fud->lt($today))
                                <span class="status-badge" style="background:#fde8e8;color:#c0392b;">
                                    <i class="bi bi-exclamation-circle"></i> Overdue
                                    <small class="d-block">{{ $client->follow_up_date->format('d M Y') }}</small>
                                </span>
                            @elseif($fud->eq($today))
                                <i class="bi bi-alarm-fill"
                                   title="Follow up today: {{ $client->follow_up_date->format('d M Y') }}"
                                   style="color:#856404; font-size:1.1rem;"></i>
                                <small class="d-block" style="color:#856404;">{{ $client->follow_up_date->format('d M Y') }}</small>
                            @else
                                <span style="color:#555;font-size:.85rem;">
                                    <i class="bi bi-calendar3"></i> {{ $client->follow_up_date->format('d M Y') }}
                                </span>
                            @endif
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td style="max-width:140px;">
                        @if($client->latestRemark)
                            <span style="font-size:.82rem;">{{ Str::limit($client->latestRemark->remark, 20) }}</span>
                            <small class="text-muted d-block">{{ $client->latestRemark->created_at->diffForHumans() }}</small>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td style="white-space:nowrap;">
                        <a href="/clients/{{ $client->id }}/edit" class="btn btn-sm btn-warning me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="/clients/{{ $client->id }}" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this client?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center text-muted py-5">
                        <i class="bi bi-people" style="font-size:2rem;"></i>
                        <p class="mt-2 mb-0">No clients yet. <a href="/clients/create">Add your first one!</a></p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>