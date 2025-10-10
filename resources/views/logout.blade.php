<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .logout-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .logout-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: #f1f3f5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 24px;
        }
        p {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .logout-form {
            margin-bottom: 20px;
        }
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }
        .btn-logout {
            background: #e74c3c;
            color: white;
            width: 100%;
        }
        .btn-logout:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }
        .btn-cancel {
            background: #ecf0f1;
            color: #333;
            width: 100%;
        }
        .btn-cancel:hover {
            background: #bdc3c7;
            transform: translateY(-2px);
        }
        .user-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            color: #555;
        }
        .user-info strong {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-icon">
            👋
        </div>
        <h1>Logout Confirmation</h1>
        <p>Are you sure you want to logout?</p>
        
        @auth
        <div class="user-info">
            <strong>Logged in as:</strong> {{ Auth::user()->name ?? Auth::user()->email }}
        </div>
        @endauth

        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="btn btn-logout">
                Yes, Logout
            </button>
        </form>

        <button type="button" onclick="window.location.href='/'" class="btn btn-cancel">
            Cancel
        </button>
    </div>
</body>
</html>