
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login | SABHORA MART</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #f7f5ef;
            font-family: Arial, sans-serif;
            color: #24352c;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            padding: 42px;
            border: 1px solid #e9e7df;
            border-radius: 12px;
            box-shadow: 0 15px 45px rgba(6, 67, 47, .08);
        }

        .brand {
            text-align: center;
            margin-bottom: 34px;
        }

        .brand-mark {
            width: 52px;
            height: 52px;
            margin: 0 auto 14px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #06432f;
            color: white;
            font-family: Georgia, serif;
            font-size: 26px;
        }

        .brand h1 {
            color: #06432f;
            font-family: Georgia, serif;
            font-size: 25px;
            letter-spacing: 1px;
        }

        .brand p {
            margin-top: 7px;
            color: #849087;
            font-size: 12px;
            letter-spacing: 2px;
        }

        h2 {
            margin-bottom: 8px;
            font-family: Georgia, serif;
            font-size: 25px;
        }

        .subtitle {
            margin-bottom: 27px;
            color: #7b847e;
            font-size: 13px;
        }

        .field { margin-bottom: 19px; }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dedfd8;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #06432f;
            box-shadow: 0 0 0 3px rgba(6, 67, 47, .08);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 4px 0 22px;
            color: #68736b;
            font-size: 13px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 6px;
            background: #06432f;
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover { background: #083827; }

        .error {
            margin-top: 7px;
            color: #c0392b;
            font-size: 12px;
        }

        .footer {
            margin-top: 27px;
            text-align: center;
            color: #9aa19b;
            font-size: 11px;
        }

        @media(max-width: 480px) {
            .login-card { padding: 30px 23px; }
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand">
        <div class="brand-mark">S</div>
        <h1>SABHORA MART</h1>
        <p>ADMINISTRATION PANEL</p>
    </div>

    <h2>Welcome Back</h2>
    <p class="subtitle">Sign in to manage your store.</p>

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <div class="field">
            <label for="email">Email Address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="admin@example.com"
                required
                autofocus
            >
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>

        <button type="submit">Sign In to Admin Panel</button>
    </form>

    <div class="footer">
        © {{ date('Y') }} SABHORA MART. All rights reserved.
    </div>
</div>

</body>
</html>
