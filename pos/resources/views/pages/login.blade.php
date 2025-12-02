<!doctype html>
<html lang="en">

<head>
    <title>Login - {{$website->name ?? "Bazaar"}}</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Fonts & CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
.google-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 350px;
    height: 45px;
    background: #fff;
    border: 1px solid #dadce0;
    border-radius: 4px;
    box-shadow: 0 1px 3px rgba(60,64,67,0.3), 0 1px 2px rgba(60,64,67,0.15);
    color: #3c4043;
    font-weight: 500;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.2s ease-in-out;
}

.google-btn:hover {
    box-shadow: 0 2px 6px rgba(60,64,67,0.3), 0 2px 4px rgba(60,64,67,0.15);
    background: #f8f9fa;
}

.google-icon-wrapper {
    margin-right: 12px;
    background: #fff;
    border-radius: 2px;
    padding: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.google-icon {
    width: 18px;
    height: 18px;
}

.btn-text {
    flex-grow: 1;
    text-align: center;
}
</style>
</head>

<body>
    <div class="auth-main relative">
        <div class="auth-wrapper v1 flex items-center w-full h-full min-h-screen">
            <div class="auth-form flex items-center justify-center grow flex-col min-h-screen relative p-6">
                <div class="w-full max-w-[350px] relative">

    <div class="card sm:my-12 w-full shadow-none">
        <div class="card-body !p-10">

            <h4 class="text-center font-medium mb-4">Login</h4>

            <div id="alert-box" style="display:none;" class="mb-3 p-2 bg-red-100 text-red-700 rounded"></div>

            <div class="mb-3">
                <input type="email" class="form-control" id="email" placeholder="Email Address" />
            </div>
            <div class="mb-4">
                <input type="password" class="form-control" id="password" placeholder="Password" />
            </div>

            <div class="flex mt-1 justify-between items-center flex-wrap mb-3">
                <div class="form-check">
                    <input class="form-check-input input-primary" type="checkbox" id="remember" />
                    <label class="form-check-label text-muted" for="remember">Remember me?</label>
                </div>
                <a href="/forgot-password" class="text-primary-500">Forgot Password?</a>
            </div>

            <div class="mt-4 text-center">
                <button type="button" id="login-btn" class="btn btn-primary w-full">Login</button>
            </div>

            <div class="flex justify-center items-center mt-6">
                <a href="{{ route('google.login') }}" class="google-btn">
                    <div class="google-icon-wrapper">
                        <img class="google-icon" src="https://developers.google.com/identity/images/g-logo.png" alt="Google Logo">
                    </div>
                    <span class="btn-text">Sign in with Google</span>
                </a>
            </div>

            <div class="flex justify-between items-end flex-wrap mt-4">
                <h6 class="font-medium mb-0">Don't have an Account?</h6>
                <a href="/register" class="text-primary-500">Create Account</a>
            </div>

        </div>
    </div>
</div>

            </div>
        </div>
    </div>

    <!-- JS -->
    <script>

document.getElementById('login-btn').addEventListener('click', function () {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();
    const remember = document.getElementById('remember').checked;
    const alertBox = document.getElementById('alert-box');

    alertBox.style.display = 'none';
    alertBox.innerHTML = '';

    // Client-side validation
    if (!email || !password) {
        alertBox.style.display = 'block';
        alertBox.innerHTML = 'Please enter both email and password.';
        return; // stop execution
    }

    fetch('/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ email, password, remember })
    })
    .then(async res => {
        const data = await res.json();
        if (res.ok && data.success) {
            
            window.location.href = data.redirect || '/dashboard';
        } else {
            alertBox.style.display = 'block';
            if (data.errors) {
                alertBox.innerHTML = Object.values(data.errors).flat().join('<br>');
            } else {
                alertBox.innerHTML = data.message || 'Invalid credentials';
            }
        }
    })
    .catch(() => {
        alertBox.style.display = 'block';
        alertBox.innerHTML = 'Something went wrong. Please try again.';
    });
});

    </script>
</body>
</html>
