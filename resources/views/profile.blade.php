<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile — ClientFlow</title>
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
        .profile-section { padding: 16px 24px; display: flex; align-items: center; gap: 12px; cursor: pointer; transition: background .2s; }
        .profile-section:hover { background: rgba(255,255,255,.07); }
        .profile-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .85rem; color: #fff; flex-shrink: 0; }
        .profile-name { color: #fff; font-size: .85rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .profile-email { color: rgba(255,255,255,.45); font-size: .72rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .logout-btn { background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1); color: rgba(255,255,255,.6); width: 100%; padding: 8px; border-radius: 8px; font-size: .85rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .logout-btn:hover { background: rgba(255,255,255,.15); color: #fff; }
        .main { margin-left: 240px; padding: 36px; }
        .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,.07); }
        .avatar-big { width: 80px; height: 80px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 2rem; color: #fff; }
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .sidebar .brand-text, .sidebar .nav-label, .profile-section { display: none; }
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
        <a href="/clients"><i class="bi bi-people-fill"></i><span class="nav-label"> Clients</span></a>
    </div>
    <div class="sidebar-bottom">
        <a href="/profile" class="profile-section" style="text-decoration:none;">
            <div class="profile-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div style="flex:1;min-width:0;">
                <div class="profile-name">{{ Auth::user()->name }}</div>
                <div class="profile-email">{{ Auth::user()->email }}</div>
            </div>
            <i class="bi bi-chevron-right" style="color:rgba(255,255,255,.3);font-size:.75rem;"></i>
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
    <div class="mb-4">
        <h4 class="fw-bold mb-0">My Profile</h4>
        <p class="text-muted small mb-0">Manage your account details and password</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- PROFILE INFO --}}
        <div class="col-md-6">
            <div class="card p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="avatar-big">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <div>
                        <h5 class="fw-bold mb-0">{{ Auth::user()->name }}</h5>
                        <p class="text-muted mb-0 small">{{ Auth::user()->email }}</p>
                        <small class="text-muted">Member since {{ Auth::user()->created_at->format('d M Y') }}</small>
                    </div>
                </div>

                <h6 class="fw-bold mb-3"><i class="bi bi-person-fill text-primary me-2"></i>Update Info</h6>

                @if($errors->hasBag('default') || $errors->has('name') || $errors->has('email'))
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="/profile">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>

        {{-- CHANGE PASSWORD --}}
        <div class="col-md-6">
            <div class="card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-lock-fill text-primary me-2"></i>Change Password</h6>

                @if($errors->has('current_password'))
                    <div class="alert alert-danger">{{ $errors->first('current_password') }}</div>
                @endif

                <form method="POST" action="/profile/password">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Password</label>
                        <input type="password" name="password" class="form-control" required>
                        <div class="form-text">Minimum 6 characters.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-primary px-4">
                        <i class="bi bi-lock me-1"></i> Update Password
                    </button>
                </form>
            </div>

            {{-- ACCOUNT STATS --}}
            <div class="card p-4 mt-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Your Activity</h6>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Total Clients Added</span>
                    <span class="fw-bold">{{ \App\Models\Client::count() }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Payments Done</span>
                    <span class="fw-bold" style="color:#1a7f2e;">{{ \App\Models\Client::where('status','Payment Done')->count() }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Follow Ups Pending</span>
                    <span class="fw-bold" style="color:#856404;">{{ \App\Models\Client::where('status','Follow Up')->count() }}</span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">New Leads</span>
                    <span class="fw-bold" style="color:#2e7df7;">{{ \App\Models\Client::where('status','New Lead')->count() }}</span>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>