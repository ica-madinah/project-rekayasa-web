<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
 
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background:
                linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)),
                url('{{ asset("img/gedung viktor.png") }}') center/cover no-repeat;
        }

        .login-box {
            width: 320px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,.3);
        }

        .header {
            background: #ffb900;
            padding: 12px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }

        .form {
            padding: 20px;
        }

        .form label {
            display: block;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form button {
            width: 100%;
            padding: 11px;
            background: #ffb900;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .form button:hover {
            background: #e6a600;
        }

        .demo {
            text-align: center;
            font-size: 11px;
            color: #555;
            padding: 12px;
            border-top: 1px solid #eee;
        }

        .student {
            position: fixed;
            bottom: 35px;
            left: 35px;
            background: #ffcc00;
            padding: 13px 18px;
            border-radius: 15px;
            font-size: 20px;
            font-weight: bold;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-bottom: 10px;
        }

        @media(max-width: 480px) {
            .login-box {
                width: 90%;
            }

            .student {
                left: 15px;
                bottom: 15px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="login-box">
        <div class="header">Admin Login</div>

        <form class="form" action="{{ route('login.store') }}" method="POST">
            @csrf

            @if ($errors->any())
                <div class="error">
                    Email atau password salah!
                </div>
            @endif

            <label>Email address</label>
            <input type="email" name="email"
                placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password"
                placeholder="Masukkan password" required>

            <button type="submit">Login</button>
        </form>

        <div class="demo">
            Admin Login
        </div>
    </div>

    <div class="student">
        ICA MADINAH<br>
        251011700245
    </div>

</body>
</html>