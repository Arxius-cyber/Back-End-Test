<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6fa;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }
        .login-card {
            width: 380px;
            padding: 30px;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }
        .login-card h4 {
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }
        .btn-custom {
            background: #0069d9;
            color: #fff;
            border-radius: 8px;
        }
        .btn-custom:hover {
            background: #0053b3;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <h4 class="text-center">Login Admin</h4>

        @if (session('error'))
            <div class="alert alert-danger py-2">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input 
                    type="text" name="username" class="form-control" 
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input 
                    type="password" name="password" class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-custom w-100 mt-2">Masuk</button>
        </form>
    </div>

</body>
</html>
