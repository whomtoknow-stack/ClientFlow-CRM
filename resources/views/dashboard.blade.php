<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — ClientFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --accent: #2e7df7; }
        body { background: #f4f7fc; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: 240px; min-height: 100vh;
            background: #1a3c5e; color: #fff;
            position: fixed; top: 0; left: 0; padding: 28px 0 0;
        }
        .profile-section { padding: 16px 24px; display: flex; align-items: center; gap: 12px; cursor: pointer; transition: background .2s; }
        .profile-section:hover { background: rgba(255,255,255,.07); }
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
        .stat-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
        .stat-card .number { font-size: 2rem; font-weight: 700; color: #1a3c5e; }
        .stat-card .label { color: #888; font-size: .9rem; }
        .stat-card .icon { font-size: 2rem; color: var(--accent); }
        .section-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
        .section-title { font-weight: 700; font-size: 1rem; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .followup-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
        .followup-item:last-child { border-bottom: none; }
        .badge-new      { background: #e3f0ff; color: #2e7df7; }
        .badge-followup { background: #fff3cd; color: #856404; }
        .badge-offer    { background: #fff0e0; color: #d4620a; }
        .badge-payment  { background: #d1f5d3; color: #1a7f2e; }
        .badge-lost     { background: #fde8e8; color: #c0392b; }
        .badge-onhold   { background: #ececec; color: #666; }
        .status-badge { padding: 3px 10px; border-radius: 20px; font-size: .78rem; font-weight: 600; }
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .sidebar .brand-text, .sidebar .nav-label { display: none; }
            .sidebar a { justify-content: center; padding: 14px; }
            .sidebar a i { font-size: 1.2rem; margin: 0; }
            .profile-section, .profile-name, .profile-email { display: none; }
            .main { margin-left: 60px; padding: 16px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand"><i class="bi bi-layers-fill me-2"></i><span class="brand-text">ClientFlow</span></div>
    <div class="mt-3">
        <a href="/dashboard" class="active"><i class="bi bi-speedometer2"></i><span class="nav-label"> Dashboard</span></a>
        <a href="/clients"><i class="bi bi-people-fill"></i><span class="nav-label"> Clients</span></a>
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
            <h4 class="fw-bold mb-0">Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening') }}, {{ Auth::user()->name }}! 👋</h4>
            <p class="text-muted small mb-0">{{ now()->format('l, d F Y') }}</p>
        </div>
        <a href="/clients/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Client
        </a>
    </div>

    @php
        $total       = \App\Models\Client::count();
        $newLeads    = \App\Models\Client::where('status','New Lead')->count();
        $followUps   = \App\Models\Client::where('status','Follow Up')->count();
        $payments    = \App\Models\Client::where('status','Payment Done')->count();
        $overdue     = \App\Models\Client::whereNotNull('follow_up_date')
                        ->whereDate('follow_up_date', '<', today())
                        ->where('status','!=','Payment Done')
                        ->where('status','!=','Lost')
                        ->count();
        $dueToday    = \App\Models\Client::whereNotNull('follow_up_date')
                        ->whereDate('follow_up_date', today())
                        ->count();
        $dueThisWeek = \App\Models\Client::whereNotNull('follow_up_date')
                        ->whereDate('follow_up_date', '>', today())
                        ->whereDate('follow_up_date', '<=', now()->addDays(7))
                        ->count();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div><div class="number">{{ $total }}</div><div class="label">Total Clients</div></div>
                <div class="icon"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div><div class="number" style="color:#c0392b;">{{ $overdue }}</div><div class="label">Overdue Follow Ups</div></div>
                <div class="icon" style="color:#c0392b;"><i class="bi bi-exclamation-circle-fill"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div><div class="number" style="color:#856404;">{{ $dueToday }}</div><div class="label">Follow Ups Today</div></div>
                <div class="icon" style="color:#856404;"><i class="bi bi-alarm-fill"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div><div class="number" style="color:#1a7f2e;">{{ $payments }}</div><div class="label">Payments Done</div></div>
                <div class="icon" style="color:#1a7f2e;"><i class="bi bi-check-circle-fill"></i></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-alarm-fill text-warning"></i> Needs Attention
                    @if($overdue > 0)<span class="badge bg-danger ms-auto">{{ $overdue }} Overdue</span>@endif
                </div>
                @php
                    $attentionClients = \App\Models\Client::whereNotNull('follow_up_date')
                        ->whereDate('follow_up_date', '<=', today())
                        ->where('status','!=','Payment Done')
                        ->where('status','!=','Lost')
                        ->orderBy('follow_up_date')
                        ->take(5)->get();
                @endphp
                @forelse($attentionClients as $c)
                @php
                    $isOverdue = $c->follow_up_date->lt(today());
                    $badgeClass = match($c->status) {
                        'New Lead' => 'badge-new', 'Follow Up' => 'badge-followup',
                        'Offer Sent' => 'badge-offer', 'Payment Done' => 'badge-payment',
                        'Lost' => 'badge-lost', 'On Hold' => 'badge-onhold', default => 'badge-new',
                    };
                @endphp
                <div class="followup-item">
                    <div>
                        <div class="fw-semibold">{{ $c->name }}@if($c->company)<small class="text-muted fw-normal"> · {{ $c->company }}</small>@endif</div>
                        <small class="{{ $isOverdue ? 'text-danger' : 'text-warning' }}">
                            <i class="bi bi-calendar3"></i> {{ $isOverdue ? 'Overdue: ' : 'Today: ' }}{{ $c->follow_up_date->format('d M Y') }}
                        </small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="status-badge {{ $badgeClass }}">{{ $c->status }}</span>
                        <a href="/clients/{{ $c->id }}/edit" class="btn btn-sm btn-outline-primary py-0">Edit</a>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-3">
                    <i class="bi bi-check-circle" style="font-size:1.8rem;color:#1a7f2e;"></i>
                    <p class="mt-2 mb-0 small">All caught up! No follow ups due.</p>
                </div>
                @endforelse
                @if($dueThisWeek > 0)
                <div class="mt-2 pt-2 border-top">
                    <small class="text-muted"><i class="bi bi-calendar-week"></i> {{ $dueThisWeek }} more follow up(s) due this week</small>
                </div>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <div class="section-card">
                <div class="section-title"><i class="bi bi-bar-chart-fill text-primary"></i> Pipeline Overview</div>
                @php
                    $statuses = [
                        'New Lead'     => ['count' => \App\Models\Client::where('status','New Lead')->count(),     'color' => '#2e7df7'],
                        'Follow Up'    => ['count' => \App\Models\Client::where('status','Follow Up')->count(),    'color' => '#856404'],
                        'Offer Sent'   => ['count' => \App\Models\Client::where('status','Offer Sent')->count(),   'color' => '#d4620a'],
                        'Payment Done' => ['count' => \App\Models\Client::where('status','Payment Done')->count(), 'color' => '#1a7f2e'],
                        'On Hold'      => ['count' => \App\Models\Client::where('status','On Hold')->count(),      'color' => '#666'],
                        'Lost'         => ['count' => \App\Models\Client::where('status','Lost')->count(),         'color' => '#c0392b'],
                    ];
                @endphp
                @foreach($statuses as $label => $data)
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span style="font-size:.9rem;color:{{ $data['color'] }};font-weight:600;">{{ $label }}</span>
                        <span style="font-size:.9rem;font-weight:700;">{{ $data['count'] }}</span>
                    </div>
                    <div style="background:#f0f0f0;border-radius:10px;height:8px;margin-top:4px;">
                        <div style="width:{{ $total > 0 ? ($data['count']/$total)*100 : 0 }}%;background:{{ $data['color'] }};height:8px;border-radius:10px;"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-12">
            <div class="section-card">
                <div class="section-title d-flex justify-content-between">
                    <span><i class="bi bi-clock-history text-primary"></i> Recently Added</span>
                    <a href="/clients" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                @php $recentClients = \App\Models\Client::latest()->take(5)->get(); @endphp
                @forelse($recentClients as $c)
                @php
                    $badgeClass = match($c->status) {
                        'New Lead' => 'badge-new', 'Follow Up' => 'badge-followup',
                        'Offer Sent' => 'badge-offer', 'Payment Done' => 'badge-payment',
                        'Lost' => 'badge-lost', 'On Hold' => 'badge-onhold', default => 'badge-new',
                    };
                @endphp
                <div class="followup-item">
                    <div>
                        <div class="fw-semibold">{{ $c->name }}@if($c->company)<small class="text-muted fw-normal"> · {{ $c->company }}</small>@endif</div>
                        <small class="text-muted"><i class="bi bi-telephone"></i> {{ $c->phone }}@if($c->service) · {{ $c->service }}@endif</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="status-badge {{ $badgeClass }}">{{ $c->status }}</span>
                        <small class="text-muted">{{ $c->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-3 mb-0">No clients yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>