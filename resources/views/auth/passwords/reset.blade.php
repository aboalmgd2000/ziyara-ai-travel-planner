<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update Password | Ziyara</title>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">
    <style>
        :root { --gold: #D4A830; --black-royal: #16100A; --white-cream: #F5EDD8; }
        body { 
            margin: 0; padding: 0; height: 100vh; display: flex; 
            justify-content: center; align-items: center; 
            background: radial-gradient(circle, #2c1f12 0%, #16100a 100%); 
            font-family: 'Nunito', sans-serif; 
        }
        .card { 
            background: var(--white-cream); padding: 40px; border-radius: 15px; 
            width: 400px; text-align: center; border: 1px solid var(--gold); 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
        }
        h2 { color: var(--black-royal); text-transform: uppercase; margin-bottom: 25px; }
        input { 
            width: 100%; padding: 12px; margin-bottom: 15px; border: none; 
            border-bottom: 2px solid rgba(0,0,0,0.1); background: transparent; 
            outline: none; text-align: center; font-size: 16px;
        }
        input:focus { border-bottom: 2px solid var(--gold); }
        .submit-btn { 
            width: 100%; padding: 12px; border-radius: 30px; 
            background: var(--black-royal); color: var(--gold); 
            border: 1px solid var(--gold); cursor: pointer; 
            font-weight: bold; text-transform: uppercase; margin-top: 10px;
        }
        .submit-btn:hover { background: var(--gold); color: var(--black-royal); }
        .error-msg { color: #ff4d4d; font-size: 12px; display: block; margin-bottom: 10px; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Update Password</h2>
        
        <form method="POST" action="{{ route('password.update') }}" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <input type="email" name="email" placeholder="Confirm Your Email" value="{{ $email ?? old('email') }}">
            @error('email') <span class="error-msg">{{ $message }}</span> @enderror

            <input type="password" name="password" placeholder="New Password">
            @error('password') <span class="error-msg">{{ $message }}</span> @enderror

            <input type="password" name="password_confirmation" placeholder="Confirm New Password">

            <button type="submit" class="submit-btn">Update Password</button>
        </form>
    </div>
</body>
</html>