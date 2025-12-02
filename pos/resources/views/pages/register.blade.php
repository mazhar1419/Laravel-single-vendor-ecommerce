<!doctype html>
<html lang="en">

<head>
    <title>Register - {{$website->name ?? "Bazaar"}}</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        #alert-box { display:none; padding:10px; border-radius:5px; margin-bottom:10px; }
        #alert-box.error { background:#f8d7da; color:#842029; }
        #alert-box.success { background:#d1e7dd; color:#0f5132; }
        #loader { display:none; }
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

                        <h4 class="text-center font-medium mb-4">Create Account</h4>

                        <div id="alert-box" class="mb-3"></div>

                        <div class="mb-3">
                            <input type="text" class="form-control" id="name" placeholder="Full Name" />
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" id="email" placeholder="Email Address" />
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="address" placeholder="Address" />
                        </div>
                        <div class="mb-3">
                            <select class="form-control" id="country">
                                <option value="">Select Country</option>
                                @foreach($countries as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="phone" placeholder="Phone" />
                        </div>

                        <div class="mt-4 text-center">
                            <button type="button" id="register-btn" class="btn btn-primary w-full">
                                Register <span id="loader">⏳</span>
                            </button>
                        </div>
<div class="flex justify-center items-center mt-6">
    <a href="{{ route('google.login') }}" 
       class="google-btn">
        <div class="google-icon-wrapper">
            <img class="google-icon" src="https://developers.google.com/identity/images/g-logo.png" alt="Google Logo">
        </div>
        <span class="btn-text">Sign in with Google</span>
    </a>
</div>



                        <div class="flex justify-between items-end flex-wrap mt-4">
                            <h6 class="font-medium mb-0">Already have an Account?</h6>
                            <a href="/login" class="text-primary-500">Login</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script>
document.getElementById('register-btn').addEventListener('click', async function () {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const address = document.getElementById('address').value.trim();
    const country = document.getElementById('country').value;
    const phone = document.getElementById('phone').value.trim();
    const alertBox = document.getElementById('alert-box');
    const loader = document.getElementById('loader');

    // Reset alert
    alertBox.style.display = 'none';
    alertBox.className = '';
    alertBox.innerHTML = '';

    // Basic frontend validation
    if(!name || !email || !address || !country || !phone){
        alertBox.style.display = 'block';
        alertBox.className = 'error';
        alertBox.innerHTML = 'All fields are required.';
        return;
    }

    // Email format check
    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-z]{2,}$/;
    if(!emailPattern.test(email)){
        alertBox.style.display = 'block';
        alertBox.className = 'error';
        alertBox.innerHTML = 'Invalid email format.';
        return;
    }

    // Show loader
    loader.style.display = 'inline';

    try {
        const res = await fetch('/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({name, email, address, country, phone})
        });

        const data = await res.json();

        if(res.ok){
            // Success - redirect to OTP verification
            alertBox.style.display = 'block';
            alertBox.className = 'success';
            alertBox.innerHTML = 'OTP sent to your email. Redirecting...';
            setTimeout(() => window.location.href = '/verify-otp', 1500);
        } else {
            // Show validation errors
            alertBox.style.display = 'block';
            alertBox.className = 'error';
            alertBox.innerHTML = Object.values(data.errors || {error: data.message}).join('<br>');
        }
    } catch(err) {
        alertBox.style.display = 'block';
        alertBox.className = 'error';
        alertBox.innerHTML = 'Something went wrong. Please try again.';
    } finally {
        loader.style.display = 'none';
    }
});
</script>
</body>
</html>
