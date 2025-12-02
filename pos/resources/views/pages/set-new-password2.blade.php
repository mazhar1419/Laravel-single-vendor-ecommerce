<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <title>Set New Password - {{$website->name}}</title>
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
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
            text-align: center;
        }

        /* Heading */
        form h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 30px;
            color: #333;
        }

        /* Input fields */
        form input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        form input[type="password"]:focus {
            border-color: #04a9f5; /* updated primary color */
            outline: none;
        }

        /* Button */
        form button {
            width: 100%;
            padding: 12px;
            background-color: #04a9f5; /* updated primary color */
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        form button:hover {
            background-color: #0388c9; /* darker shade on hover */
        }

        /* Links */
        form a {
            display: inline-block;
            margin-top: 20px;
            color: #04a9f5;
            text-decoration: none;
            font-size: 14px;
        }

 

        /* Optional alert box */
        #alert-box {
            display: none;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <form action="{{ route('set-new-password.submit') }}" method="POST">
        @csrf
        <h1>Set New Password</h1>
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
        <button type="submit">Set Password</button>
    </form>
</body>

</html>
