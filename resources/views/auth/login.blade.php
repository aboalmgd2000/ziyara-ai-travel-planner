<!DOCTYPE html>
<html lang="en">

<head>
    <title>Ziyara — Royal Entrance</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* CSS الملكي المدمج */
        :root {
            --gold: #D4A830;
            --gold-dark: #B8861A;
            --black-royal: #16100A;
            --white-cream: #F5EDD8;
            --error: #ff4d4d;
        }

        *,
        *:before,
        *:after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito', sans-serif;
        }

        body {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: radial-gradient(circle, #2c1f12 0%, #16100a 100%);
            overflow: hidden;
        }

        .cont {
            overflow: hidden;
            position: relative;
            width: 900px;
            height: 550px;
            background: var(--white-cream);
            border-radius: 15px;
            border: 1px solid var(--gold-dark);
            box-shadow: 0 19px 38px rgba(0, 0, 0, 0.5);
        }

        .form {
            position: relative;
            width: 640px;
            height: 100%;
            padding: 50px 30px;
            transition: transform 1.2s ease-in-out;
        }

        h2 {
            width: 100%;
            font-size: 30px;
            text-align: center;
            color: var(--black-royal);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        label {
            display: block;
            width: 280px;
            margin: 20px auto 0;
            text-align: center;
        }

        label span {
            font-size: 12px;
            font-weight: 700;
            color: var(--gold-dark);
            text-transform: uppercase;
            display: block;
            text-align: left;
        }

        input {
            display: block;
            width: 100%;
            margin-top: 5px;
            font-size: 16px;
            padding-bottom: 5px;
            border: none;
            border-bottom: 1px solid rgba(0, 0, 0, 0.2);
            text-align: center;
            background: transparent;
            outline: none;
        }

        input:focus {
            border-bottom: 2px solid var(--gold);
        }

        .error-msg {
            color: var(--error);
            font-size: 11px;
            display: block;
            margin-top: 5px;
            text-align: left;
            font-weight: 600;
        }

        .submit {
            display: block;
            margin: 40px auto 0;
            width: 260px;
            height: 40px;
            border-radius: 30px;
            color: var(--gold);
            background: var(--black-royal);
            border: 1px solid var(--gold);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .submit:hover {
            background: var(--gold);
            color: var(--black-royal);
        }

        .forgot-pass {
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
            color: var(--black-royal);
            cursor: pointer;
        }

        .social-media {
            width: 100%;
            text-align: center;
            margin-top: 20px;
        }

        .social-media ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social-media ul li {
            width: 35px;
            height: 35px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--gold-dark);
            cursor: pointer;
        }

        .sub-cont {
            overflow: hidden;
            position: absolute;
            left: 640px;
            top: 0;
            width: 900px;
            height: 100%;
            padding-left: 260px;
            background: var(--white-cream);
            transition: transform 1.2s ease-in-out;
        }

        .cont.s-signup .sub-cont {
            transform: translate3d(-640px, 0, 0);
        }

        .img {
            overflow: hidden;
            z-index: 2;
            position: absolute;
            left: 0;
            top: 0;
            width: 260px;
            height: 100%;
            padding-top: 360px;
        }

        .img:before {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            width: 900px;
            height: 100%;
            background-image: url('https://images.unsplash.com/photo-1503177119275-0aa32b3a9368?q=80&w=1000');
            background-size: cover;
            transition: transform 1.2s ease-in-out;
        }

        .img:after {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
        }

        .cont.s-signup .img:before {
            transform: translate3d(640px, 0, 0);
        }

        .img-text {
            z-index: 2;
            position: absolute;
            left: 0;
            top: 50px;
            width: 100%;
            padding: 0 20px;
            text-align: center;
            color: #fff;
            transition: transform 1.2s ease-in-out;
        }

        .img-text h2 {
            color: var(--gold);
            margin-bottom: 10px;
        }

        .cont.s-signup .img-text.m-up {
            transform: translateX(520px);
        }

        .img-text.m-in {
            transform: translateX(-520px);
        }

        .cont.s-signup .img-text.m-in {
            transform: translateX(0);
        }

        .img-btn {
            z-index: 2;
            position: relative;
            width: 100px;
            height: 36px;
            margin: 0 auto;
            background: transparent;
            color: #fff;
            border: 2px solid #fff;
            border-radius: 30px;
            text-transform: uppercase;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .img-btn span {
            position: absolute;
            transition: transform 1.2s;
        }

        .img-btn span.m-in {
            transform: translateY(-72px);
        }

        .cont.s-signup .img-btn span.m-in {
            transform: translateY(0);
        }

        .cont.s-signup .img-btn span.m-up {
            transform: translateY(72px);
        }

        .sign-up {
            transform: translate3d(-900px, 0, 0);
        }

        .cont.s-signup .sign-up {
            transform: translate3d(0, 0, 0);
        }
    </style>
</head>

<body>
    <div class="cont {{ $errors->has('name') || $errors->has('password_confirmation') ? 's-signup' : '' }}">

        <div class="form sign-in">
            <h2>Sign In</h2>
            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf
                <label>
                    <span>Email Address</span>
                    <input type="email" name="email" value="{{ old('email') }}">
                    @error('email')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </label>
                <label>
                    <span>Password</span>
                    <input type="password" name="password">
                    @error('password')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </label>
                <p class="forgot-pass">
                    <a href="{{ route('password.request') }}" style="text-decoration: none; color: inherit;">
                        Forgot password?
                    </a>
                </p>
                <button class="submit" type="submit">Sign In</button>
            </form>

            <div class="social-media">
                <ul>
                    <li><i class="fab fa-facebook-f"></i></li>
                    <li><i class="fab fa-google"></i></li>
                    <li><i class="fab fa-instagram"></i></li>
                </ul>
            </div>
        </div>

        <div class="sub-cont">
            <div class="img">
                <div class="img-text m-up">
                    <h2>New here?</h2>
                    <p>Sign up and discover the royal wonders of Egypt!</p>
                </div>
                <div class="img-text m-in">
                    <h2>One of us?</h2>
                    <p>Just sign in to continue your journey.</p>
                </div>
                <div class="img-btn">
                    <span class="m-up">Sign Up</span>
                    <span class="m-in">Sign In</span>
                </div>
            </div>

            <div class="form sign-up">
                <h2>Sign Up</h2>
                <form method="POST" action="{{ route('register') }}" novalidate>
                    @csrf
                    <label>
                        <span>Name</span>
                        <input type="text" name="name" value="{{ old('name') }}">
                        @error('name')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </label>
                    <label>
                        <span>Email</span>
                        <input type="email" name="email" value="{{ old('email') }}">
                        @error('email')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </label>
                    <label>
                        <span>Password</span>
                        <input type="password" name="password">
                        @error('password')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </label>
                    <label>
                        <span>Confirm Password</span>
                        <input type="password" name="password_confirmation">
                    </label>
                    <button type="submit" class="submit">Sign Up Now</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.img-btn').addEventListener('click', function() {
            document.querySelector('.cont').classList.toggle('s-signup');
        });
    </script>
</body>

</html>
