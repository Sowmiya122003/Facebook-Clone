<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title", "My App")</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    @stack('styles')
    {{-- <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f0f2f5;
            color: #1c1e21;
        }
        body>div {
            width: 430px;
            margin: 40px auto;
            background-color: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }
        img {
            vertical-align: middle;
            margin-right: 5px;
        }
        body>div>p:first-of-type {
            display: inline;
            font-weight: bold;
            font-size: 18px;
            color: #0866ff
        }
        h4 {
            font-size: 24px;
            margin: 25px 0 8px;
            text-align: center;
        }
        h4+p {
            font-size: 15px;
            text-align: center;
            margin-bottom: 20px;
            line-height: 1.4;
            color: #606770;
        }
        label {
            display: block;
            font-size: 13px;
            color: #606770;
            font-weight: bold;
            margin: 12px 0 6px;
        }
        input,select {
            height: 40px;
            border: 1px solid #ccd0d5;
            border-radius: 6px;
            padding: 9px;
            font-size: 15px;
            outline: none;
        }
        input:focus,select:focus {
            border-color: #1877f2;
        }
        input[type='text']:nth-of-type(1),input[type='text']:nth-of-type(2) {
            width: 48%;
            display: inline-block;
        }
        input[type='text']:nth-of-type(1) {
            margin-right: 6px;
        }
        form>p {
            font-size: 11px;
            color: #606770;
            line-height: 1.4;
            margin: 10px 0;
        }
        a {
            color: #1877f2;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
            }
        #gender {
            width: 100%;
        }
        input[type='text']:nth-of-type(3),input[tupe='password'] {
            width: 100%;
            margin-bottom: 5px;
        }
        button {
            display: block;
            width: 100%;
            height: 42px;
            border: none;
            border-radius: 6px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 12px;
        }
        button:first-of-type {
            background-color: #175ea4;
            color: white
        }
        button:first-of-type:hover {
            background-color: #175ea4;
        }
        button:last-of-type {
            background-color: transparent;
            color: #1877f2;
            font-size: 15px;
        }
        .dob-row {
            display: flex;
            gap: 10px;
        }
        .dob-row .DOB {
            width: 100%;
        }
        @media(max-width:600px) {
            body>div {
                width: 95%;
                margin: 20px auto;
                padding: 18px;
                box-shadow: none;
            }
            h4 {
                font-size: 22px;
                }
            input[type='text']:nth-of-type(1),input[type='text']:nth-of-type(2) {
                width: 100%;
                margin-right: 0;
                margin-bottom: 8px;
            }
            select {
                margin-right: 10px;
            }

        }
        @media (max-width:360px) {
            body>div {
                padding: 14px;
            }
            h4 {
                font-size: 20px;
            }
            input,select,button {
                font-size: 14px;
            }
        }
        .errorinput {
            border: 1px solid red;
        }
        .error {
            font-size: 11px;
            color: red;
        }

    </style> --}}
    {{-- @stack('styles') --}}
</head>
<body>
    @yield('content')
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
