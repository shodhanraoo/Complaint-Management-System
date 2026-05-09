<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Login – CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0f172a; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .auth-card { background: #1e293b; border: 1px solid rgba(255,255,255,.08); border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,.4); width: 100%; max-width: 440px; overflow: hidden; }
        .auth-header { background: linear-gradient(135deg, #b45309, #92400e); padding: 36px 36px 28px; text-align: center; }
        .auth-header .icon { width: 56px; height: 56px; background: rgba(255,255,255,.15); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #fff; margin: 0 auto 14px; }
        .auth-header h2 { font-family: 'Syne', sans-serif; font-size: 1.4rem; font-weight: 800; color: #fff; margin: 0 0 4px; }
        .auth-header p { color: rgba(255,255,255,.7); font-size: .85rem; margin: 0; }
        .auth-body { padding: 32px 36px; }
        .form-control { background: rgba(255,255,255,.06); border: 1.5px solid rgba(255,255,255,.1); color: #e2e8f0; border-radius: 10px; padding: 11px 14px; font-size: .875rem; }
        .form-control::placeholder { color: #475569; }
        .form-control:focus { background: rgba(255,255,255,.09); border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,.15); color: #e2e8f0; }
        .form-label { font-size: .8rem; font-weight: 600; color: #94a3b8; margin-bottom: 6px; }
        .btn-login { background: #d97706; color: #fff; border: none; border-radius: 10px; padding: 12px; font-weight: 700; font-size: .95rem; width: 100%; }
        .btn-login:hover { background: #b45309; }
        .input-icon { position: relative; }
        .input-icon i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #475569; font-size: .95rem; }
        .input-icon .form-control { padding-left: 40px; }
        .role-badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(245,158,11,.15); border: 1px solid rgba(245,158,11,.3); border-radius: 20px; padding: 5px 14px; color: #fbbf24; font-size: .75rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div>
        <div class="auth-card">
            <div class="auth-header">
                <div class="icon"><i class="bi bi-person-badge-fill"></i></div>
                <h2>Manager Portal</h2>
                <p>Restricted access – authorized personnel only</p>
            </div>
            <div class="auth-body">
                <div class="text-center">
                    <span class="role-badge"><i class="bi bi-shield-lock-fill"></i> Manager / Co-Manager</span>
                </div>

                @if($errors->any())
                    <div class="alert py-2 mb-3" style="font-size:.85rem;border-radius:10px;background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#fca5a5;">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('manager.login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <div class="input-icon">
                            <i class="bi bi-envelope"></i>
                            <input type="email" name="email" class="form-control" placeholder="manager@company.com" value="{{ old('email') }}" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-icon">
                            <i class="bi bi-lock"></i>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="d-flex align-items-center gap-2" style="font-size:.83rem;color:#64748b;cursor:pointer;">
                            <input type="checkbox" name="remember" class="form-check-input m-0"> Remember me
                        </label>
                    </div>
                    <button type="submit" class="btn-login">Sign In <i class="bi bi-arrow-right ms-1"></i></button>
                </form>

                <div class="text-center mt-4" style="font-size:.8rem;">
                    <a href="{{ route('home') }}" style="color:#475569;text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Back to home</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
