<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OneClean</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: #0b0f1a;
            overflow: hidden;
        }

        /* glow */
        .glow1 {
            position: absolute;
            width: 320px;
            height: 320px;
            background: #4f46e5;
            filter: blur(140px);
            border-radius: 50%;
            top: -80px;
            left: -80px;
            opacity: 0.5;
        }

        .glow2 {
            position: absolute;
            width: 320px;
            height: 320px;
            background: #06b6d4;
            filter: blur(140px);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
            opacity: 0.4;
        }

        /* navbar */
        .top-bar {
            position: fixed;
            top: 18px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 10;
        }

        .top-bar a {
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .login {
            background: #4f46e5;
            color: #fff;
            box-shadow: 0 0 20px rgba(79,70,229,0.4);
        }

        .login:hover {
            transform: translateY(-1px);
        }

        .register {
            border: 1px solid #64748b;
            color: #e2e8f0;
            background: transparent;
        }

        .register:hover {
            background: #1e293b;
        }

        /* center */
        .center {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .logo {
            width: 90px;
            margin-bottom: 15px;
            filter: drop-shadow(0 0 10px rgba(79,70,229,0.5));
        }

        .title {
            font-size: 46px;
            font-weight: 800;
            color: #e2e8f0;
            letter-spacing: 1px;
        }

        .subtitle {
            font-size: 14px;
            color: #94a3b8;
            margin-top: 6px;
        }

        .badge {
            margin-top: 14px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #cbd5e1;
            font-size: 12px;
            backdrop-filter: blur(10px);
        }

        .footer {
            position: absolute;
            bottom: 15px;
            width: 100%;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <div class="glow1"></div>
    <div class="glow2"></div>

    <!-- tombol -->
    <div class="top-bar">
        <a href="{{ route('login') }}" class="login">Login</a>
        <a href="{{ route('register') }}" class="register">Register</a>
    </div>

    <!-- center -->
    <div class="center">
        <img src="{{ asset('vendor/adminlte/dist/img/logo4G.png') }}" class="logo" alt="logo">

        <div class="title">OneClean</div>
    </div>

    <div class="footer">
        © 2026 OneClean
    </div>

</body>
</html>