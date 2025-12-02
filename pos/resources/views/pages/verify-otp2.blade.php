<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <title>Verify OTP - {{$website->name}}</title>
    <style>
        /* Body setup */
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f5f6fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        /* Form container as card */
        form {
            background-color: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 350px;
            text-align: center;
        }

        /* Heading */
        form h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }

        /* Input fields */
        form input[type="text"],
        form input[type="email"],
        form input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        form input[type="text"]:focus,
        form input[type="email"]:focus,
        form input[type="password"]:focus {
            border-color: #04a9f5;
            outline: none;
        }

        /* Button */
        form button {
            width: 100%;
            padding: 12px;
            background-color: #04a9f5;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        form button:hover {
            background-color: #0388c9;
        }

        /* Links */
        form a {
            display: inline-block;
            margin-top: 20px;
            color: #04a9f5;
            text-decoration: none;
            font-size: 14px;
        }


        /* Timer */
        #timer {
            display: block;
            margin-bottom: 15px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>

<body>
    <form action="{{ route('verify-otp.submit') }}" method="POST">
        @csrf
        <h1>Verify OTP</h1>
        <input type="text" name="otp" placeholder="Enter OTP" required>

        <!-- Timer display -->
        <span id="timer">02:00</span>

        <button type="submit">Verify OTP</button>
        <a href="/forgot-password">Resend OTP</a>
    </form>

    <script>
        let timerEl = document.getElementById('timer');
        let timeLeft = 120; // 2 minutes in seconds

        const countdown = setInterval(() => {
            let minutes = Math.floor(timeLeft / 60).toString().padStart(2, '0');
            let seconds = (timeLeft % 60).toString().padStart(2, '0');
            timerEl.textContent = `${minutes}:${seconds}`;
            timeLeft--;

            if (timeLeft < 0) {
                clearInterval(countdown);
                window.location.href = '/forgot-password';
            }
        }, 1000);
    </script>
</body>

</html>
