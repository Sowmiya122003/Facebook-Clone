<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Password Reset</title>
</head>
<body>
        <h5>Welcome to Facebook {{ $name }}</h5>
        <p>Your Passowrd Rest Link is:</p>
            <a href="{{ $resetlink }}">Reset Your Password</a>
</body>
</html>
