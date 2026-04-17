<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>後台登入</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1b2d23, #2d6a4f);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
            max-width: 420px;
            width: 100%;
        }
        .login-header {
            background: linear-gradient(135deg, #2d6a4f, #52b788);
            border-radius: 16px 16px 0 0;
            padding: 2rem;
            text-align: center;
            color: white;
        }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center py-5">
    <div class="login-card">
        <div class="login-header">
            <h4 class="mb-1">🏔️ Trail Log 後台</h4>
            <p class="opacity-75 small mb-0">管理員登入</p>
        </div>
        <div class="p-4">

            @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-warning">
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">電子郵件</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}" placeholder="admin@example.com" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">密碼</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="••••••••" required>
                </div>
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">記住我</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                    登入後台
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="/" class="text-muted small">← 返回前台</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>