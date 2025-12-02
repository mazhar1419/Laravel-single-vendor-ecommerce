<!doctype html>
<html lang="en">

<head>
    <title>Verify OTP - {{$website->name ?? "Bazaar"}}</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
<div class="auth-main relative">
    <div class="auth-wrapper flex items-center justify-center min-h-screen">
        <div class="w-full max-w-[350px] bg-white shadow-md rounded-lg p-6">
            <h4 class="text-center font-medium mb-4">OTP Verification</h4>

            @if(session('success'))
                <div class="p-2 bg-green-100 text-green-700 rounded mb-3">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-2 bg-red-100 text-red-700 rounded mb-3">
                    {{ implode(', ', $errors->all()) }}
                </div>
            @endif

            <form method="POST" action="{{ url('/verify-otp') }}">
                @csrf
                <div class="mb-3">
                    <input type="number" name="otp" class="form-control" placeholder="Enter 6-digit OTP" required />
                </div>

                <div class="flex justify-between items-center mb-3">
                    <small class="text-gray-500">OTP expires in <span id="timer">02:00</span></small>
                    <a href="{{ url('/register') }}" class="text-sm text-blue-500">Resend OTP</a>
                </div>

                <button type="submit" class="btn btn-primary w-full">Verify OTP</button>
            </form>
        </div>
    </div>
</div>

<script>
// Countdown timer for 2 minutes
let timeLeft = 120; // seconds
const timerDisplay = document.getElementById('timer');

const countdown = setInterval(() => {
    let minutes = Math.floor(timeLeft / 60);
    let seconds = timeLeft % 60;
    seconds = seconds < 10 ? '0' + seconds : seconds;

    timerDisplay.textContent = `${minutes}:${seconds}`;

    if (timeLeft <= 0) {
        clearInterval(countdown);
        timerDisplay.textContent = "Expired";
    }
    timeLeft--;
}, 1000);
</script>

</body>
</html>
