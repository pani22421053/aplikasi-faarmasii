<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Apotek Tanjung Sari Farma</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --biru-figma: #00BFEE;
            --hijau-mint: #65E2C2;
            --biru-gelap: #00769A;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 950px;
            width: 100%;
            display: flex;
            min-height: 550px;
        }

        .login-image {
            flex: 1.5;
        }

        .login-form-section {
            background-color: var(--biru-figma);
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            align-items: center;
        }

        .logo-box {
            background: white;
            padding: 10px 15px;
            border-radius: 12px;
            display: block;
            margin:0 auto 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width:fit-content ;
        }

        .logo-box img {
            height: 120px;
            width: auto;
            display:block;
            margin: 0 auto;
        }

        .input-group-custom {
            background: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            padding: 5px 15px;
            margin-bottom: 15px;
            width: 100%;
        }

        .input-group-custom i {
            color: var(--biru-figma);
            margin-right: 10px;
        }

        .input-group-custom input {
            border: none;
            outline: none;
            width: 100%;
            padding: 10px;
            color: #333;
        }

        .btn-login {
            background-color: var(--hijau-mint);
            color: var(--biru-gelap);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 700;
            width: 100%;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #52c7aa;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-image" style="background: url('{{ asset('images/obat.jpeg') }}') center/cover no-repeat;"></div>
        
        <div class="login-form-section text-center">
            <div class="logo-box">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Apotek">
            </div>
            
            <h4 class="mb-4 fw-bold">Selamat Datang</h4>

            @if(session()->has('loginError'))
                <div class="alert alert-danger py-2 text-center" style="font-size: 0.8rem; border-radius: 10px; width: 100%;">
                    {{ session('loginError') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="w-100">
                @csrf
                
                <div class="text-start mb-1"><label class="form-label ms-3">Username</label></div>
                <div class="input-group-custom">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Masukkan username" required autofocus>
                </div>

                <div class="text-start mb-1"><label class="form-label ms-3">Password</label></div>
                <div class="input-group-custom">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="********" required>
                </div>

                <button type="submit" class="btn-login">Log In</button>
            </form>
            
            <p class="mt-4 small opacity-75">© 2026 Apotek Tanjung Sari Farma</p>
        </div>
    </div>

</body>
</html>