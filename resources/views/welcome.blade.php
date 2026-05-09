<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        .hero-wrap { text-align: center; max-width: 780px; width: 100%; }

        .logo-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(26,86,219,.2);
            border: 1px solid rgba(26,86,219,.4);
            border-radius: 40px;
            padding: 8px 20px;
            color: #93c5fd;
            font-size: .82rem;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            margin-bottom: 28px;
        }

        h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(2rem, 6vw, 3.2rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 16px;
        }

        h1 span {
            background: linear-gradient(135deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 1.05rem;
            margin-bottom: 52px;
            line-height: 1.7;
        }

        .portal-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }

        @media (max-width: 560px) { .portal-grid { grid-template-columns: 1fr; } }

        .portal-card {
            background: #1e293b;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 20px;
            padding: 36px 28px;
            text-decoration: none;
            transition: all .2s;
            display: block;
        }

        .portal-card:hover {
            background: #253348;
            border-color: rgba(255,255,255,.16);
            transform: translateY(-4px);
            box-shadow: 0 20px 60px rgba(0,0,0,.4);
        }

        .portal-icon {
            width: 60px; height: 60px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem;
            margin: 0 auto 20px;
        }

        .portal-user .portal-icon   { background: rgba(26,86,219,.2); color: #60a5fa; }
        .portal-manager .portal-icon { background: rgba(245,158,11,.15); color: #fbbf24; }

        .portal-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 1.15rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 8px;
        }

        .portal-card p {
            color: #64748b;
            font-size: .85rem;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .portal-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .85rem;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 10px;
            transition: all .15s;
        }

        .portal-user .portal-btn   { background: #1a56db; color: #fff; }
        .portal-user .portal-btn:hover { background: #1341b0; }
        .portal-manager .portal-btn { background: rgba(245,158,11,.15); color: #fbbf24; border: 1px solid rgba(245,158,11,.3); }
        .portal-manager .portal-btn:hover { background: rgba(245,158,11,.25); }

        .features {
            display: flex;
            justify-content: center;
            gap: 32px;
            flex-wrap: wrap;
            color: #475569;
            font-size: .8rem;
        }

        .features span { display: flex; align-items: center; gap: 6px; }
        .features i { color: #22c55e; }
    </style>
</head>
<body>
    <div class="hero-wrap">
        <div class="logo-badge">
            <i class="bi bi-shield-check"></i>
            Complaint Management System
        </div>

        <h1>Resolve Issues.<br><span>Build Trust.</span></h1>

        <p class="subtitle">
            A streamlined platform for submitting, tracking, and resolving<br>
            complaints with full transparency and real-time analytics.
        </p>

        <div class="portal-grid">
            <!-- User Portal -->
            <div class="portal-card portal-user">
                <div class="portal-icon"><i class="bi bi-person-circle"></i></div>
                <h3>User Portal</h3>
                <p>Submit complaints, track resolution status in real time, and stay updated on every step.</p>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="{{ route('user.login') }}" class="portal-btn text-decoration-none">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                    <a href="{{ route('user.register') }}" class="portal-btn text-decoration-none" style="background:rgba(26,86,219,.12);color:#60a5fa;border:1px solid rgba(26,86,219,.3);">
                        <i class="bi bi-person-plus"></i> Register
                    </a>
                </div>
            </div>

            <!-- Manager Portal -->
            <div class="portal-card portal-manager">
                <div class="portal-icon"><i class="bi bi-person-badge-fill"></i></div>
                <h3>Manager Portal</h3>
                <p>Manage complaints end-to-end: assign, resolve, and generate detailed analytics reports.</p>
                <a href="{{ route('manager.login') }}" class="portal-btn text-decoration-none">
                    <i class="bi bi-box-arrow-in-right"></i> Manager Login
                </a>
            </div>
        </div>

        <div class="features">
            <span><i class="bi bi-check-circle-fill"></i> Dual Database Architecture</span>
            <span><i class="bi bi-check-circle-fill"></i> Real-time Status Tracking</span>
            <span><i class="bi bi-check-circle-fill"></i> Analytics & Reports</span>
            <span><i class="bi bi-check-circle-fill"></i> Role-based Access</span>
        </div>
    </div>
</body>
</html>
