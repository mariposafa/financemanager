<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow p-4 text-center" style="width: 22rem;">
        <h4 class="mb-4">Are you sure you want to log out?</h4>

        <form method="POST" action="{{ url('/logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger w-100">Logout</button>
        </form>

        <a href="{{ url()->previous() }}" class="btn btn-secondary w-100 mt-3">Cancel</a>
    </div>

</body>
</html>
