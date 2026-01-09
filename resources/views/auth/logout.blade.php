<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico?v=2') }}" type="image/x-icon">
    <style>
        :root {
            --primary-dark: #1f1f1f;
            --secondary-dark: #2a2a2a;
            --tertiary-dark: #1a1a1a;
            --text-light: #f5f5f5;
            --text-muted: #a0a0a0;
            --text-secondary: #d0d0d0;
        }

        body {
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 50%, #0a0a0a 100%) !important;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Helvetica Neue', sans-serif;
            min-height: 100vh;
        }

        .logout-card {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary-dark) 50%, var(--tertiary-dark) 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 60px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), 0 0 40px rgba(255, 255, 255, 0.05);
            animation: fadeIn 0.6s ease-out;
            width: 100%;
            max-width: 420px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-container {
            margin-bottom: 35px;
            text-align: center;
        }

        .logo-box {
            width: 90px;
            height: 90px;
            margin: 0 auto;
            background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            line-height: 1;
            box-shadow: 0 12px 35px rgba(255, 255, 255, 0.15), 0 0 30px rgba(255, 255, 255, 0.1);
            animation: slideDown 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }

        .logo-box::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.4) 0%, transparent 100%);
            border-radius: 20px;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logout-title {
            color: var(--text-light);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: -0.3px;
        }

        .logout-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 28px;
            font-weight: 600;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .logout-description {
            color: var(--text-secondary);
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 32px;
            font-weight: 500;
        }

        .logout-form {
            margin-bottom: 12px;
        }

        .btn-logout {
            background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);
            color: #ffffff;
            border: none;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            border-radius: 10px;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            box-shadow: 0 8px 20px rgba(244, 63, 94, 0.3);
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(244, 63, 94, 0.4);
            color: #ffffff;
        }

        .btn-logout:active {
            transform: translateY(0);
        }

        .btn-cancel {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            border: 1.5px solid rgba(255, 255, 255, 0.25);
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            border-radius: 10px;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            width: 100%;
            text-decoration: none;
            display: block;
            margin-top: 12px;
            text-align: center;
        }

        .btn-cancel:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.35);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 255, 255, 0.15);
            color: var(--text-light);
            text-decoration: none;
        }

        .btn-cancel:active {
            transform: translateY(0);
        }

        @media (max-width: 480px) {
            .logout-card {
                padding: 45px 30px;
            }

            .logout-title {
                font-size: 24px;
            }

            .logo-box {
                width: 80px;
                height: 80px;
                font-size: 40px;
                margin-bottom: 25px;
            }

            .logout-description {
                font-size: 14px;
                margin-bottom: 28px;
            }

            .btn-logout,
            .btn-cancel {
                padding: 12px 24px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="logout-card">
        <div class="logo-container">
            <div class="logo-box">⚠️</div>
        </div>

        <h1 class="logout-title text-center">Goodbye</h1>
        <div class="logout-subtitle text-center">Logout Confirmation</div>

        <p class="logout-description text-center">You are about to logout from your account.<br>Are you sure want to log out?</p>

        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>

        <a href="/" class="btn-cancel">Cancel</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>