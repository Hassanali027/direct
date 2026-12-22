<!doctype html>
<html lang="en">
<head>
    <link rel="icon" href="{{ asset('images/favicon-direct-custom-boxes.png') }}" type="image/png">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · Direct Custom Boxes</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --teal: #0F4C5C;
            --teal-dark: #0B3C49;
            --teal-light: #E7F0F2;
            --orange: #FB8500;
            --orange-hover: #E27600;
            --cream: #FFFDF7;
            --ink: #0B0B0B;
            --muted: #465C63;
            --line: #CBDADD;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            place-items: center;
            padding: clamp(20px, 5vw, 64px);
            color: var(--ink);
            font: 400 15px/1.5 'DM Sans', sans-serif;
            background: radial-gradient(ellipse at 18% 12%, #216374, transparent 58%),
                        linear-gradient(140deg, var(--teal), var(--teal-dark));
        }

        .login-wrapper { width: min(100%, 480px); }

        .login-card {
            overflow: hidden;
            background: var(--cream);
            border: 1px solid rgb(255 255 255 / 25%);
            border-radius: 24px;
            box-shadow: 0 22px 72px rgb(0 24 31 / 35%);
        }

        .login-panel { padding: clamp(28px, 5vw, 56px); }
        .login-header { margin-bottom: 24px; }
        .brand-logo { display: block; width: min(170px, 100%); height: auto; margin-bottom: 24px; }
        .login-header h1 { margin: 0; color: var(--teal-dark); font-size: clamp(27px, 4vw, 36px); line-height: 1.1; letter-spacing: -0.04em; }
        .login-header p { margin: 8px 0 0; color: var(--muted); }

        .form-group { margin-bottom: 17px; }
        .form-group > label { display: block; margin-bottom: 6px; font-weight: 700; }
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .prefix-icon { position: absolute; left: 14px; color: var(--teal); pointer-events: none; }

        .input-wrapper input {
            width: 100%;
            min-height: 48px;
            padding: 10px 42px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
            color: var(--ink);
            font: inherit;
        }

        .input-wrapper input::placeholder { color: var(--muted); }
        .input-wrapper input:focus { border-color: var(--teal); outline: 3px solid var(--teal-light); }

        .toggle-password {
            position: absolute;
            right: 4px;
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: var(--teal);
            cursor: pointer;
        }

        .toggle-password:hover { background: var(--teal-light); }
        .form-options { margin-bottom: 22px; }
        .remember-me { display: inline-flex; align-items: center; gap: 8px; color: var(--muted); cursor: pointer; }
        .remember-me input { width: 16px; height: 16px; margin: 0; accent-color: var(--teal); }

        .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            min-height: 48px;
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            background: var(--orange);
            color: var(--ink);
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-submit:hover { background: var(--orange-hover); }
        button:focus-visible, .remember-me input:focus-visible { outline: 2px solid var(--teal); outline-offset: 3px; }

        .alert { display: flex; align-items: center; gap: 9px; padding: 11px 13px; margin-bottom: 18px; border: 1px solid; border-radius: 10px; font-size: 14px; }
        .alert-danger { background: #FFF0F0; color: #972323; border-color: #F2CDCD; }
        .alert-success { background: #EAF8EF; color: #20683B; border-color: #C9E8D4; }
        .footer-copy { margin: 19px 0 0; color: var(--teal-light); font-size: 13px; text-align: center; }

    </style>
</head>
<body>

<main class="login-wrapper">
    <div class="login-card">
        <div class="login-panel">
            <div class="login-header">
                <img src="{{ asset('images/direct-custom-boxes.png') }}" alt="Direct Custom Boxes" class="brand-logo">
                <h1>Admin Portal</h1>
                <p>Sign in to manage your website content.</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success" role="status">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Admin Email</label>
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter admin email" autocomplete="username" required>
                        <i class="fa-solid fa-envelope prefix-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" autocomplete="current-password" required>
                        <i class="fa-solid fa-lock prefix-icon"></i>
                        <button type="button" class="toggle-password" aria-label="Show password" aria-controls="password" onclick="togglePasswordVisibility(this)">
                            <i class="fa-regular fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" checked>
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Sign In to Dashboard</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <footer class="footer-copy">&copy; {{ date('Y') }} Direct Custom Boxes.</footer>
</main>

<script>
    function togglePasswordVisibility(button) {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            button.setAttribute('aria-label', 'Hide password');
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            button.setAttribute('aria-label', 'Show password');
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>

</body>
</html>
