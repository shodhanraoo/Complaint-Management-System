<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login – CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .auth-card { background: #fff; border-radius: 20px; box-shadow: 0 4px 40px rgba(0,0,0,.1); overflow: hidden; width: 100%; max-width: 440px; }
        .auth-header { background: linear-gradient(135deg, #1a56db 0%, #1e40af 100%); padding: 36px 36px 28px; text-align: center; }
        .auth-header .icon { width: 56px; height: 56px; background: rgba(255,255,255,.2); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #fff; margin: 0 auto 14px; }
        .auth-header h2 { font-family: 'Syne', sans-serif; font-size: 1.4rem; font-weight: 800; color: #fff; margin: 0 0 4px; }
        .auth-header p { color: rgba(255,255,255,.7); font-size: .85rem; margin: 0; }
        .auth-body { padding: 32px 36px; }
        .form-control { border-radius: 10px; border: 1.5px solid #e2e8f0; padding: 11px 14px; font-size: .875rem; transition: border-color .15s, box-shadow .15s; }
        .form-control:focus { border-color: #1a56db; box-shadow: 0 0 0 3px rgba(26,86,219,.1); }
        .form-label { font-size: .8rem; font-weight: 600; color: #475569; margin-bottom: 6px; }
        .btn-login { background: #1a56db; color: #fff; border: none; border-radius: 10px; padding: 12px; font-weight: 700; font-size: .95rem; width: 100%; transition: background .15s; }
        .btn-login:hover { background: #1341b0; }
        .input-icon { position: relative; }
        .input-icon i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: .95rem; }
        .input-icon .form-control { padding-left: 40px; }
        .divider { text-align: center; color: #94a3b8; font-size: .8rem; margin: 16px 0; position: relative; }
        .divider::before, .divider::after { content: ''; position: absolute; top: 50%; width: 40%; height: 1px; background: #e2e8f0; }
        .divider::before { left: 0; } .divider::after { right: 0; }
    </style>
</head>
<body>
    <div>
        <div class="auth-card">
            <div class="auth-header">
                <div class="icon"><i class="bi bi-person-fill"></i></div>
                <h2>User Login</h2>
                <p>Access your complaint portal</p>
            </div>
            <div class="auth-body">
                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-3" style="font-size:.85rem;border-radius:10px;background:#fee2e2;border:none;color:#991b1b;">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('user.login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <div class="input-icon">
                            <i class="bi bi-envelope"></i>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-icon">
                            <i class="bi bi-lock"></i>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <label class="d-flex align-items-center gap-2" style="font-size:.83rem;color:#475569;cursor:pointer;">
                            <input type="checkbox" name="remember" class="form-check-input m-0"> Remember me
                        </label>
                    </div>
                    <button type="submit" class="btn-login">Sign In <i class="bi bi-arrow-right ms-1"></i></button>
                </form>

                <div class="divider">or</div>

                <div class="text-center" style="font-size:.85rem;color:#64748b;">
                    Don't have an account?
                    <a href="{{ route('user.register') }}" style="color:#1a56db;font-weight:600;text-decoration:none;">Register here</a>
                </div>

                <div class="text-center mt-4" style="font-size:.8rem;">
                    <a href="{{ route('home') }}" style="color:#94a3b8;text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Back to home</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
