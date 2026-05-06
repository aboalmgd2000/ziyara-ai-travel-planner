<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password | Ziyara</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #D4A830;
            --black-royal: #16100A;
            --white-cream: #F5EDD8;
        }
        body {
            margin: 0; padding: 0; height: 100vh; display: flex; justify-content: center; align-items: center;
            background: radial-gradient(circle, #2c1f12 0%, #16100a 100%);
            font-family: 'Nunito', sans-serif;
        }
        .card {
            background: var(--white-cream); padding: 40px; border-radius: 15px; width: 400px;
            text-align: center; border: 1px solid var(--gold); box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        h2 { color: var(--black-royal); text-transform: uppercase; margin-bottom: 10px; }
        p { font-size: 14px; color: #555; margin-bottom: 25px; line-height: 1.6; }
        input {
            width: 100%; padding: 12px; margin-bottom: 10px; border: none;
            border-bottom: 2px solid rgba(0,0,0,0.1); background: transparent; outline: none; text-align: center;
        }
        input:focus { border-bottom: 2px solid var(--gold); }
        .submit-btn {
            width: 100%; padding: 12px; border-radius: 30px; background: var(--black-royal);
            color: var(--gold); border: 1px solid var(--gold); cursor: pointer; font-weight: bold; text-transform: uppercase;
        }
        .submit-btn:hover { background: var(--gold); color: var(--black-royal); }
        .success-msg { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 13px; }
        .error-msg { color: #ff4d4d; font-size: 12px; display: block; margin-bottom: 15px; }
        .back-link { display: block; margin-top: 20px; color: var(--black-royal); text-decoration: none; font-size: 13px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Reset Password</h2>
        <p>Enter your email address and we will send you a royal link to reset your password.</p>

        @if (session('status'))
            <div class="success-msg">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" novalidate>
            @csrf
            <input type="email" name="email" placeholder="Your Email Address" value="{{ old('email') }}">
            @error('email') <span class="error-msg">{{ $message }}</span> @enderror
            
            <button type="submit" class="submit-btn">Send Reset Link</button>
        </form>

        <a href="{{ route('login') }}" class="back-link">← Back to Sign In</a>
    </div>
</body>
</html>