<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@lang('Too Many Requests')</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #f8f9ff, #eef3ff);
            font-family: "Public Sans", Arial, sans-serif;
            color: #42526e;
        }
        .card {
            width: min(92vw, 560px);
            background: #fff;
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(67, 89, 113, 0.12);
            text-align: center;
        }
        .code {
            width: 84px;
            height: 84px;
            line-height: 84px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: rgba(255, 171, 0, 0.12);
            color: #ff9800;
            font-size: 1.75rem;
            font-weight: 700;
        }
        p { color: #7a869a; line-height: 1.7; }
        a {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 18px;
            border-radius: 12px;
            background: #696cff;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="code">429</div>
        <h1>@lang('Too many requests')</h1>
        <p>{{ $exception->getMessage() ?: __('You are sending requests too quickly. Please wait a moment and try again.') }}</p>
        <a href="{{ url()->previous() ?: url('/') }}">@lang('Go back')</a>
    </div>
</body>
</html>
