<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($client) ? 'Edit' : 'Add' }} Client — ClientFlow</title>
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
        .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,.07); }
        .remark-item { padding: 10px 14px; background: #f8fbff; border-left: 3px solid #2e7df7; border-radius: 0 8px 8px 0; margin-bottom: 10px; }
        .remark-item:last-child { margin-bottom: 0; }
        .remark-text { font-size: .9rem; color: #333; }
        .remark-time { font-size: .75rem; color: #999; margin-top: 4px; }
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
    <div class="mb-4">
        <h4 class="fw-bold mb-0">{{ isset($client) ? 'Edit Client' : 'Add New Client' }}</h4>
        <p class="text-muted small mb-0">{{ isset($client) ? 'Update details and add new remark' : 'Fill in the details below' }}</p>
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card p-4">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ isset($client) ? '/clients/'.$client->id : '/clients' }}">
                    @csrf
                    @if(isset($client)) @method('PUT') @endif
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Client Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $client->name ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company Name</label>
                            <input type="text" name="company" class="form-control" value="{{ old('company', $client->company ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $client->email ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $client->phone ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Source</label>
                            <select name="source" class="form-select">
                                @foreach(['Direct', 'Referral', 'Social Media', 'Cold Outreach', 'Website', 'Other'] as $src)
                                    <option value="{{ $src }}" {{ old('source', $client->source ?? 'Direct') == $src ? 'selected' : '' }}>{{ $src }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Service / Interest</label>
                            <input type="text" name="service" class="form-control" placeholder="e.g. Web Design, Consulting..." value="{{ old('service', $client->service ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select">
                                @foreach(['New Lead', 'Follow Up', 'Offer Sent', 'Payment Done', 'Lost', 'On Hold'] as $st)
                                    <option value="{{ $st }}" {{ old('status', $client->status ?? 'New Lead') == $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Follow Up Date</label>
                            <input type="date" name="follow_up_date" class="form-control"
                                value="{{ old('follow_up_date', isset($client) && $client->follow_up_date ? $client->follow_up_date->format('Y-m-d') : '') }}">
                            <div class="form-text">When should you follow up?</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ isset($client) ? 'Add New Remark' : 'Remark' }}</label>
                            <textarea name="remark" class="form-control" rows="3"
                                placeholder="{{ isset($client) ? 'Type a new remark to add to history...' : 'Initial notes about this client...' }}"></textarea>
                            @if(isset($client))
                                <div class="form-text text-primary"><i class="bi bi-info-circle"></i> Leave blank if no new update.</div>
                            @endif
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">{{ isset($client) ? 'Update Client' : 'Add Client' }}</button>
                        <a href="/clients" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        @if(isset($client))
        <div class="col-md-5">
            <div class="card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Remarks History</h6>
                @if($client->clientRemarks->count() > 0)
                    @foreach($client->clientRemarks as $remark)
                        <div class="remark-item">
                            <div class="remark-text">{{ $remark->remark }}</div>
                            <div class="remark-time">
                                <i class="bi bi-clock"></i> {{ $remark->created_at->format('d M Y, h:i A') }}
                                <span class="text-primary ms-1">({{ $remark->created_at->diffForHumans() }})</span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-chat-left-text" style="font-size:2rem;"></i>
                        <p class="mt-2 mb-0 small">No remarks yet.</p>
                    </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>