<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Verify OTP</title>
</head>
<body>
    <h1>Verify OTP</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <form action="{{ route('otp.verify') }}" method="POST">
        @csrf
        <input type="text" name="code" placeholder="6-digit code" maxlength="6" required>
        <button type="submit">Verify</button>
    </form>
</body>
</html>
