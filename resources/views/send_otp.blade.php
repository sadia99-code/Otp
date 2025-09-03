<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Send OTP</title>
</head>
<body>
    <h1>Send OTP</h1>

    @if(session('message'))
        <p style="color:green">{{ session('message') }}</p>
    @endif
    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <form action="{{ route('otp.send') }}" method="POST">
        @csrf
        <input type="email" name="email" placeholder="Enter email" required>
        <button type="submit">Send OTP</button>
    </form>
</body>
</html>
