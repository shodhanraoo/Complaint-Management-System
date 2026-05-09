<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .auth-card { background: #fff; border-radius: 20px; box-shadow: 0 4px 40px rgba(0,0,0,.1); overflow: hidden; width: 100%; max-width: 480px; }
        .auth-header { background: linear-gradient(135deg, #1a56db 0%, #1e40af 100%); padding: 32px 36px 24px; text-align: center; }
        .auth-header .icon { width: 52px; height: 52px; background: rgba(255,255,255,.2); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; color: #fff; margin: 0 auto 12px; }
        .auth-header h2 { font-family: 'Syne', sans-serif; font-size: 1.3rem; font-weight: 800; color: #fff; margin: 0 0 4px; }
        .auth-header p { color: rgba(255,255,255,.7); font-size: .83rem; margin: 0; }
        .auth-body { padding: 28px 36px 32px; }
        .form-control { border-radius: 10px; border: 1.5px solid #e2e8f0; padding: 11px 14px; font-size: .875rem; }
        .form-control:focus { border-color: #1a56db; box-shadow: 0 0 0 3px rgba(26,86,219,.1); }
        .form-label { font-size: .8rem; font-weight: 600; color: #475569; margin-bottom: 5px; }
        .btn-register { background: #1a56db; color: #fff; border: none; border-radius: 10px; padding: 12px; font-weight: 700; font-size: .95rem; width: 100%; }
        .btn-register:hover { background: #1341b0; }
        .input-group-text { background: #f8fafc; border-color: #e2e8f0; color: #94a3b8; }
    </style>
</head>
<body>
    <div>
        <div class="auth-card">
            <div class="auth-header">
                <div class="icon"><i class="bi bi-person-plus-fill"></i></div>
                <h2>Create Account</h2>
                <p>Register to submit and track complaints</p>
            </div>
            <div class="auth-body">
                @if($errors->any())
                    <div class="alert py-2 mb-3" style="font-size:.85rem;border-radius:10px;background:#fee2e2;border:none;color:#991b1b;">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('user.register') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Full Name <span style="color:#ef4444">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="John Doe" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email Address <span style="color:#ef4444">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="+91 98765 43210" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" placeholder="City, State" value="{{ old('address') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Password <span style="color:#ef4444">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Confirm Password <span style="color:#ef4444">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn-register">Create Account <i class="bi bi-arrow-right ms-1"></i></button>
                        </div>
                    </div>
                </form>

                <div class="text-center mt-3" style="font-size:.85rem;color:#64748b;">
                    Already have an account?
                    <a href="{{ route('user.login') }}" style="color:#1a56db;font-weight:600;text-decoration:none;">Login</a>
                </div>
                <div class="text-center mt-3" style="font-size:.8rem;">
                    <a href="{{ route('home') }}" style="color:#94a3b8;text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Back to home</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
