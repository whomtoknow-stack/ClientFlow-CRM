<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClientFlow — Client Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a3c5e;
            --primary-light: #2a5298;
            --accent: #2e7df7;
            --accent-dark: #1a6de0;
            --light: #f4f7fc;
            --text: #1e293b;
            --muted: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; color: var(--text); overflow-x: hidden; }

        h1, h2, h3, h4 { font-family: 'Sora', sans-serif; }

        /* ── NAVBAR ── */
        .navbar {
            background: var(--primary);
            padding: 16px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0,0,0,.2);
        }
        .navbar-brand {
            color: #fff !important;
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: -.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand-dot { width: 10px; height: 10px; background: var(--accent); border-radius: 50%; display: inline-block; }
        .nav-link { color: rgba(255,255,255,.75) !important; font-weight: 500; font-size: .95rem; transition: color .2s; }
        .nav-link:hover { color: #fff !important; }
        .btn-nav-login { border: 1.5px solid rgba(255,255,255,.4); color: #fff; padding: 8px 24px; border-radius: 8px; font-weight: 600; font-size: .9rem; transition: all .2s; }
        .btn-nav-login:hover { background: rgba(255,255,255,.1); color: #fff; }
        .btn-nav-start { background: var(--accent); color: #fff; padding: 8px 24px; border-radius: 8px; font-weight: 600; font-size: .9rem; border: none; transition: all .2s; }
        .btn-nav-start:hover { background: var(--accent-dark); color: #fff; transform: translateY(-1px); }

        /* ── HERO ── */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, #1e4d8c 50%, #2563ab 100%);
            min-height: 88vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(46,125,247,.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,.04) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero-content { position: relative; z-index: 2; }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(46,125,247,.15);
            border: 1px solid rgba(46,125,247,.3);
            color: #7eb8ff;
            padding: 6px 16px;
            border-radius: 100px;
            font-size: .85rem;
            font-weight: 600;
            margin-bottom: 24px;
            letter-spacing: .3px;
        }
        .hero h1 {
            font-size: clamp(2.4rem, 5vw, 3.8rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.1;
            letter-spacing: -1.5px;
            margin-bottom: 20px;
        }
        .hero h1 span { color: #7eb8ff; }
        .hero p {
            font-size: 1.15rem;
            color: rgba(255,255,255,.75);
            line-height: 1.7;
            max-width: 500px;
            margin-bottom: 36px;
        }
        .btn-hero-primary {
            background: var(--accent);
            color: #fff;
            padding: 14px 32px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all .25s;
            box-shadow: 0 4px 20px rgba(46,125,247,.4);
        }
        .btn-hero-primary:hover { background: var(--accent-dark); color: #fff; transform: translateY(-2px); box-shadow: 0 8px 28px rgba(46,125,247,.5); }
        .btn-hero-secondary {
            background: rgba(255,255,255,.08);
            color: #fff;
            padding: 14px 32px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            border: 1.5px solid rgba(255,255,255,.2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all .25s;
        }
        .btn-hero-secondary:hover { background: rgba(255,255,255,.15); color: #fff; }

        /* Hero visual card */
        .hero-visual {
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 20px;
            padding: 28px;
            backdrop-filter: blur(10px);
        }
        .mini-card {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .mini-card:last-child { margin-bottom: 0; }
        .mini-avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .9rem; color: #fff; flex-shrink: 0;
        }
        .mini-card-info { flex: 1; }
        .mini-card-name { color: #fff; font-weight: 600; font-size: .9rem; }
        .mini-card-sub { color: rgba(255,255,255,.5); font-size: .78rem; margin-top: 2px; }
        .mini-status {
            padding: 3px 10px; border-radius: 20px;
            font-size: .72rem; font-weight: 700;
        }
        .s-green { background: rgba(34,197,94,.2); color: #4ade80; }
        .s-yellow { background: rgba(234,179,8,.2); color: #fbbf24; }
        .s-blue { background: rgba(59,130,246,.2); color: #93c5fd; }
        .hero-visual-title { color: rgba(255,255,255,.5); font-size: .78rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 16px; }

        /* hero stats row */
        .hero-stats { display: flex; gap: 32px; margin-top: 40px; }
        .hero-stat-num { font-family: 'Sora', sans-serif; font-size: 1.6rem; font-weight: 800; color: #fff; }
        .hero-stat-label { font-size: .8rem; color: rgba(255,255,255,.5); margin-top: 2px; }

        /* ── LOGOS STRIP ── */
        .logos-strip { background: #fff; padding: 28px 0; border-bottom: 1px solid #eee; }
        .logos-strip p { color: var(--muted); font-size: .85rem; font-weight: 500; text-align: center; margin-bottom: 0; }

        /* ── FEATURES ── */
        .features { background: var(--light); padding: 100px 0; }
        .section-label { font-size: .8rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--accent); margin-bottom: 12px; }
        .section-title { font-size: clamp(1.8rem, 3vw, 2.6rem); font-weight: 800; color: var(--text); letter-spacing: -1px; line-height: 1.2; }
        .section-sub { color: var(--muted); font-size: 1.05rem; margin-top: 12px; line-height: 1.6; }
        .feature-card {
            background: #fff;
            border-radius: 16px;
            padding: 36px 30px;
            height: 100%;
            border: 1px solid #e8edf5;
            transition: all .25s;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--accent);
            transform: scaleX(0);
            transition: transform .3s;
        }
        .feature-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(26,60,94,.1); }
        .feature-card:hover::before { transform: scaleX(1); }
        .feature-icon-wrap {
            width: 56px; height: 56px;
            background: #e8f0fe;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
            font-size: 1.5rem;
            color: var(--accent);
        }
        .feature-card h5 { font-weight: 700; font-size: 1.05rem; margin-bottom: 10px; color: var(--text); }
        .feature-card p { color: var(--muted); font-size: .93rem; line-height: 1.6; margin: 0; }

        /* ── STATS ── */
        .stats { background: var(--primary); padding: 80px 0; position: relative; overflow: hidden; }
        .stats::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(ellipse at 50% 50%, rgba(46,125,247,.1) 0%, transparent 70%);
        }
        .stat-item { text-align: center; position: relative; z-index: 1; }
        .stat-num { font-family: 'Sora', sans-serif; font-size: 3rem; font-weight: 800; color: #fff; letter-spacing: -2px; }
        .stat-num span { color: var(--accent); }
        .stat-desc { color: rgba(255,255,255,.6); font-size: .95rem; margin-top: 6px; }
        .stat-divider { width: 1px; background: rgba(255,255,255,.1); }

        /* ── HOW IT WORKS ── */
        .how { padding: 100px 0; background: #fff; }
        .step-wrap { display: flex; gap: 24px; align-items: flex-start; padding: 28px; border-radius: 16px; transition: all .25s; }
        .step-wrap:hover { background: var(--light); }
        .step-num {
            width: 52px; height: 52px; border-radius: 14px;
            background: var(--primary); color: #fff;
            font-family: 'Sora', sans-serif; font-weight: 800; font-size: 1.2rem;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .step-title { font-weight: 700; font-size: 1.05rem; margin-bottom: 6px; }
        .step-desc { color: var(--muted); font-size: .93rem; line-height: 1.6; margin: 0; }

        /* ── TESTIMONIAL ── */
        .testimonial { background: var(--light); padding: 100px 0; }
        .quote-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            border: 1px solid #e8edf5;
            position: relative;
        }
        .quote-mark { font-size: 5rem; line-height: 1; color: #e8f0fe; font-family: Georgia, serif; position: absolute; top: 16px; left: 28px; }
        .quote-text { font-size: 1.1rem; line-height: 1.7; color: var(--text); margin-bottom: 20px; position: relative; z-index: 1; padding-top: 20px; }
        .quote-author { font-weight: 700; color: var(--text); }
        .quote-role { color: var(--muted); font-size: .88rem; }

        /* ── CTA ── */
        .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, #2563ab 100%);
            padding: 100px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            top: -100px; left: 50%;
            transform: translateX(-50%);
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(46,125,247,.2) 0%, transparent 70%);
            border-radius: 50%;
        }
        .cta-section h2 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; color: #fff; letter-spacing: -1px; margin-bottom: 16px; position: relative; z-index: 1; }
        .cta-section p { color: rgba(255,255,255,.7); font-size: 1.1rem; margin-bottom: 36px; position: relative; z-index: 1; }

        /* ── FOOTER ── */
        footer { background: #0d1f35; color: rgba(255,255,255,.5); padding: 32px 0; }
        .footer-brand { color: #fff; font-family: 'Sora', sans-serif; font-weight: 800; font-size: 1.2rem; }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp .7s ease forwards; }
        .delay-1 { animation-delay: .1s; opacity: 0; }
        .delay-2 { animation-delay: .25s; opacity: 0; }
        .delay-3 { animation-delay: .4s; opacity: 0; }
        .delay-4 { animation-delay: .55s; opacity: 0; }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="/">
            <i class="bi bi-layers-fill me-1"></i> ClientFlow
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="nav">
            <ul class="navbar-nav align-items-center gap-3">
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#how">How it works</a></li>
                <li class="nav-item"><a href="/login" class="btn-nav-login text-decoration-none">Login</a></li>
                <li class="nav-item"><a href="/register" class="btn-nav-start text-decoration-none">Get Started</a></li>
            </ul>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 hero-content">
                <div class="hero-badge fade-up delay-1">
                    <i class="bi bi-stars"></i> Built for modern businesses
                </div>
                <h1 class="fade-up delay-2">
                    Turn Client Chaos Into<br><span>Clarity & Revenue</span>
                </h1>
                <p class="fade-up delay-3">
                    ClientFlow gives you a single, powerful workspace to track every client, follow up at the right time, and close more deals — without the spreadsheet headaches.
                </p>
                <div class="d-flex gap-3 flex-wrap fade-up delay-4">
                    <a href="/register" class="btn-hero-primary">
                        Start for Free <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="#features" class="btn-hero-secondary">
                        <i class="bi bi-play-circle"></i> See how it works
                    </a>
                </div>
                <div class="hero-stats fade-up delay-4">
                    <div>
                        <div class="hero-stat-num">500+</div>
                        <div class="hero-stat-label">Clients tracked</div>
                    </div>
                    <div style="width:1px;background:rgba(255,255,255,.1);"></div>
                    <div>
                        <div class="hero-stat-num">3x</div>
                        <div class="hero-stat-label">Faster follow-ups</div>
                    </div>
                    <div style="width:1px;background:rgba(255,255,255,.1);"></div>
                    <div>
                        <div class="hero-stat-num">99%</div>
                        <div class="hero-stat-label">Less missed leads</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1 fade-up delay-3">
                <div class="hero-visual">
                    <p class="hero-visual-title">Live Client Pipeline</p>
                    <div class="mini-card">
                        <div class="mini-avatar" style="background:#2e7df7;">AK</div>
                        <div class="mini-card-info">
                            <div class="mini-card-name">Arjun Kapoor · TechNova</div>
                            <div class="mini-card-sub"><i class="bi bi-alarm" style="font-size:.7rem;"></i> Follow up: Today</div>
                        </div>
                        <span class="mini-status s-yellow">Follow Up</span>
                    </div>
                    <div class="mini-card">
                        <div class="mini-avatar" style="background:#1a7f2e;">SR</div>
                        <div class="mini-card-info">
                            <div class="mini-card-name">Sara Rhodes · DesignCo</div>
                            <div class="mini-card-sub">Offer sent · Web Redesign</div>
                        </div>
                        <span class="mini-status s-green">Payment Done</span>
                    </div>
                    <div class="mini-card">
                        <div class="mini-avatar" style="background:#d4620a;">MV</div>
                        <div class="mini-card-info">
                            <div class="mini-card-name">Marco Vega · StartupX</div>
                            <div class="mini-card-sub">Source: Referral · Mobile App</div>
                        </div>
                        <span class="mini-status s-blue">Offer Sent</span>
                    </div>
                    <div style="margin-top:16px; padding-top:16px; border-top:1px solid rgba(255,255,255,.1); display:flex; justify-content:space-between;">
                        <span style="color:rgba(255,255,255,.4); font-size:.78rem;">3 clients need attention today</span>
                        <span style="color:#7eb8ff; font-size:.78rem; font-weight:600;">View all →</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section class="features" id="features">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-6">
                <p class="section-label">Why ClientFlow</p>
                <h2 class="section-title">Everything a growing business needs</h2>
                <p class="section-sub">Stop juggling spreadsheets, sticky notes, and WhatsApp threads. ClientFlow puts your entire client operation in one clean place.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon-wrap"><i class="bi bi-person-lines-fill"></i></div>
                    <h5>Complete Client Profiles</h5>
                    <p>Store names, companies, contacts, deal stage, source, and service interest — everything you need to know about a client, always at your fingertips.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon-wrap"><i class="bi bi-alarm-fill"></i></div>
                    <h5>Smart Follow-Up Alerts</h5>
                    <p>Set a follow-up date for any client and your dashboard will surface exactly who needs your attention today — no more missed opportunities.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon-wrap"><i class="bi bi-clock-history"></i></div>
                    <h5>Full Remarks History</h5>
                    <p>Every conversation, update, and note is saved in a timestamped timeline. Never lose context on a client again — even months later.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon-wrap"><i class="bi bi-kanban-fill"></i></div>
                    <h5>Visual Pipeline Overview</h5>
                    <p>See your entire sales pipeline at a glance — from New Lead to Payment Done. Know exactly where each client stands in the journey.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon-wrap"><i class="bi bi-funnel-fill"></i></div>
                    <h5>Filter & Search Instantly</h5>
                    <p>Find any client by name, company, or filter by status in seconds. Built for speed so you spend less time hunting and more time selling.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon-wrap"><i class="bi bi-shield-lock-fill"></i></div>
                    <h5>Secure & Private</h5>
                    <p>Your client data is protected behind secure login. Only your team sees what matters — no public access, no data leaks.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<section class="stats">
    <div class="container">
        <div class="row text-center justify-content-center align-items-center g-0">
            <div class="col-md-3 stat-item py-3">
                <div class="stat-num">500<span>+</span></div>
                <div class="stat-desc">Clients Managed</div>
            </div>
            <div class="col-md-1 d-none d-md-flex justify-content-center">
                <div style="width:1px; height:60px; background:rgba(255,255,255,.15);"></div>
            </div>
            <div class="col-md-3 stat-item py-3">
                <div class="stat-num">3<span>x</span></div>
                <div class="stat-desc">Faster Follow-Ups</div>
            </div>
            <div class="col-md-1 d-none d-md-flex justify-content-center">
                <div style="width:1px; height:60px; background:rgba(255,255,255,.15);"></div>
            </div>
            <div class="col-md-3 stat-item py-3">
                <div class="stat-num">99<span>%</span></div>
                <div class="stat-desc">Less Missed Leads</div>
            </div>
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="how" id="how">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <p class="section-label">How it works</p>
                <h2 class="section-title">Up and running in minutes</h2>
                <p class="section-sub">No training needed. No complicated setup. Just sign up, add your clients, and start closing.</p>
            </div>
            <div class="col-lg-6 offset-lg-1">
                <div class="step-wrap">
                    <div class="step-num">1</div>
                    <div>
                        <p class="step-title">Create your account</p>
                        <p class="step-desc">Sign up in 30 seconds. No credit card, no complicated onboarding — just your name and email.</p>
                    </div>
                </div>
                <div class="step-wrap">
                    <div class="step-num">2</div>
                    <div>
                        <p class="step-title">Add your clients</p>
                        <p class="step-desc">Enter client details, set their status, and add a follow-up date. Takes under a minute per client.</p>
                    </div>
                </div>
                <div class="step-wrap">
                    <div class="step-num">3</div>
                    <div>
                        <p class="step-title">Let the dashboard guide you</p>
                        <p class="step-desc">Every morning, open your dashboard and instantly see who needs attention, who's overdue, and where your pipeline stands.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIAL --}}
<section class="testimonial">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-5">
                <p class="section-label">What people say</p>
                <h2 class="section-title">Trusted by small teams</h2>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="quote-card">
                    <div class="quote-mark">"</div>
                    <p class="quote-text">Before ClientFlow I was losing track of leads in WhatsApp. Now I open my dashboard and instantly know who to call. Closed 2 deals this week just from the follow-up alerts.</p>
                    <div class="quote-author">Riya Sharma</div>
                    <div class="quote-role">Freelance Designer</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="quote-card">
                    <div class="quote-mark">"</div>
                    <p class="quote-text">The remarks history is a game changer. I can see everything I discussed with a client 3 months ago in seconds. It makes every follow-up call so much more professional.</p>
                    <div class="quote-author">Arjun Mehta</div>
                    <div class="quote-role">Agency Owner</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="quote-card">
                    <div class="quote-mark">"</div>
                    <p class="quote-text">Simple, fast, and does exactly what I need. I tried three other tools before this — they were all too complicated. ClientFlow took 10 minutes to set up and I've used it every day since.</p>
                    <div class="quote-author">Priya Nair</div>
                    <div class="quote-role">Sales Consultant</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section">
    <div class="container">
        <h2>Stop losing clients to disorganisation</h2>
        <p>Join teams already using ClientFlow to manage better, follow up faster, and close more.</p>
        <a href="/register" class="btn-hero-primary" style="display:inline-flex;">
            Create Free Account <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>

{{-- FOOTER --}}
<footer>
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="footer-brand"><i class="bi bi-layers-fill me-1"></i> ClientFlow</div>
            <p class="mb-0" style="font-size:.85rem;">&copy; {{ date('Y') }} ClientFlow. All rights reserved.</p>
            <div style="font-size:.85rem;">
                <a href="/login" style="color:rgba(255,255,255,.4); text-decoration:none; margin-right:16px;">Login</a>
                <a href="/register" style="color:rgba(255,255,255,.4); text-decoration:none;">Register</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>