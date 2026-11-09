<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSI Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link rel="icon" href="{{ asset('images\psi_icon.ico') }}">

    <style>
        :root {
            --accent-soft: rgba(209, 47, 36, 0.15);
            --text-muted: #8a8380;
            --ink: #241413;
        }

        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }

        h1,
        h2,
        .brand {
            font-family: 'Sora', sans-serif;
        }

        .brand-mark img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            border-radius: 10%;
        }

        html,
        body {
            height: 100%;
            margin: 0;
        }

        .split-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* LEFT: image panel */
        .image-panel {
            flex: 1 1 70%;
            position: relative;
            background: url("{{ asset('images/LOGIN_BACKGROUND.webp') }}") center/cover no-repeat;
            display: flex;
            align-items: flex-end;
            padding: 3rem;
        }

        .image-panel::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 18, 38, 0.15) 0%, rgba(15, 18, 38, 0.75) 100%);
        }

        .image-panel-content {
            position: relative;
            z-index: 1;
            color: #fff;
            max-width: 420px;
        }

        .image-panel-content .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 700;
            font-size: 1.15rem;
            margin-bottom: 1.25rem;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #d12f24;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .image-panel-content h2 {
            font-size: 1.5rem;
            line-height: 1.4;
            margin-bottom: 0.5rem;
        }

        .image-panel-content p {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.9rem;
        }

        /* RIGHT: form panel */
        .form-panel {
            flex: 1 1 30%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fafafc;
            padding: 2rem;
        }

        .form-inner {
            width: 100%;
            max-width: 380px;
        }

        h1.title {
            color: var(--ink);
            font-size: 1.7rem;
            margin-bottom: 0.3rem;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .form-label {
            color: var(--ink);
            font-size: 0.82rem;
            font-weight: 500;
            margin-bottom: 0.4rem;
        }

        .input-group-modern {
            position: relative;
            margin-bottom: 1.15rem;
        }

        .input-group-modern i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .input-group-modern input {
            width: 100%;
            background: #fff;
            border: 1px solid #e3e5ee;
            border-radius: 10px;
            padding: 0.7rem 0.9rem 0.7rem 2.5rem;
            color: var(--ink);
            font-size: 0.92rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-group-modern input::placeholder {
            color: #a7abc0;
        }

        .input-group-modern input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .row-between {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
        }

        .form-check-label {
            color: var(--text-muted);
        }

        .form-check-input:checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .link-muted {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }

        .link-muted:hover {
            text-decoration: underline;
        }

        .btn-signin {
            width: 100%;
            border: none;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .btn-signin:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(108, 99, 255, 0.35);
            color: #fff;
        }

        .divider {
            display: flex;
            align-items: center;
            color: var(--text-muted);
            font-size: 0.78rem;
            margin: 1.5rem 0;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e3e5ee;
        }

        .divider span {
            padding: 0 0.75rem;
        }

        .signup-text {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        #errorAlert {
            background: rgba(255, 80, 80, 0.08);
            border: 1px solid rgba(255, 80, 80, 0.25);
            color: #d63e3e;
            font-size: 0.85rem;
            border-radius: 10px;
        }

        .alert-sm {
            padding: 10px;
            font-size: .875rem;
            margin-bottom: .5rem;
        }

        /* Stack on small screens */
        @media (max-width: 900px) {
            .split-wrapper {
                flex-direction: column;
            }

            .image-panel {
                flex: 0 0 220px;
            }
        }
    </style>
</head>

<body>

    <div class="split-wrapper">

        <!-- LEFT: image panel -->
        <div class="image-panel">
            <div class="image-panel-content">
                <div class="brand">
                    PSI Online
                </div>
                <h2>Manage everything in one place.</h2>
                <p> © 2026 Camerahaus. All Rights Reserved.
                </p>
            </div>
        </div>

        <!-- RIGHT: form panel -->
        <div class="form-panel">
            <div class="form-inner">
                <h1 class="title">PSI Online</h1>
                <p class="subtitle">Please sign in to continue</p>
                @if (session('error'))
                    <div class="alert alert-danger alert-sm" role="alert">
                        {{ session('error') }}

                    </div>
                @endif

                <div id="errorAlert" class="alert d-none py-2 px-3 mb-3" role="alert"></div>

                <form id="loginForm" method="POST" action="{{ route('login') }}">
                    @csrf
                    <label class="form-label" for="email">Email</label>
                    <div class="input-group-modern">
                        <i class="bi bi-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="you@example.com" required>
                    </div>

                    <label class="form-label" for="password">Password</label>
                    <div class="input-group-modern">
                        <i class="bi bi-lock"></i>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                    </div>

                    <div class="row-between">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <a href="#" class="link-muted">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-dark btn-signin">Sign in</button>
                </form>
            </div>
        </div>

    </div>

</body>

</html>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');

        if (alert) {
            setTimeout(() => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }, 1000); // 1 second
        }
    });
</script>
