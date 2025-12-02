<!doctype html>
<html lang="en">

<head>
    <title>Set Password - {{$website->name ?? "Bazaar"}}</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Fonts & CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div class="auth-main relative">
        <div class="auth-wrapper v1 flex items-center w-full h-full min-h-screen">
            <div class="auth-form flex items-center justify-center grow flex-col min-h-screen relative p-6">
                <div class="w-full max-w-[350px] relative">
                    <div class="card sm:my-12 w-full shadow-none">
                        <div class="card-body !p-10">

                            <h4 class="text-center font-medium mb-4">Set Your Password</h4>

                            <div id="alert-box" style="display:none;" class="mb-3 p-2 bg-red-100 text-red-700 rounded"></div>

                            <div class="mb-3">
                                <input type="password" class="form-control" id="password" placeholder="New Password" />
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" id="password_confirmation" placeholder="Confirm Password" />
                            </div>

                            <div class="mt-4 text-center">
                                <button type="button" id="set-password-btn" class="btn btn-primary w-full">Save Password</button>
                            </div>

                            <div class="flex justify-center mt-4">
                                <a href="/login" class="text-primary-500">Back to Login</a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        document.getElementById('set-password-btn').addEventListener('click', function () {
            const password = document.getElementById('password').value.trim();
            const confirm = document.getElementById('password_confirmation').value.trim();
            const alertBox = document.getElementById('alert-box');

            if (!password || !confirm) {
                alertBox.style.display = 'block';
                alertBox.innerHTML = 'Please fill in both fields.';
                return;
            }
            if (password !== confirm) {
                alertBox.style.display = 'block';
                alertBox.innerHTML = 'Passwords do not match.';
                return;
            }

            fetch('/set-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ password, password_confirmation: confirm })
            })
            .then(async res => {
                if (res.ok) {
                    window.location.href = '/login';
                } else {
                    let data = await res.json();
                    alertBox.style.display = 'block';
                    alertBox.innerHTML = Object.values(data.errors || {error: data.message}).join('<br>');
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
